<?php

declare(strict_types=1);

namespace App\Support\Attendance;

use App\Models\AttendanceTerminal;
use Illuminate\Database\Eloquent\Builder;

final class AttendanceSecurityTerminalScope
{
    public static function resolve(
        AttendanceTerminal $security
    ): array {
        $companyId = (int) $security->company_id;
        $branchId = (int) $security->branch_id;

        abort_unless(
            $companyId > 0
            && $branchId > 0
            && $security->isAvailable()
            && data_get(
                $security->settings,
                'terminal_type',
                'attendance'
            ) === 'security',
            403
        );

        $settings = $security->settings ?? [];

        $configured = array_key_exists('linked_terminal_ids', $settings)
            ? $settings['linked_terminal_ids']
            : [];

        // Compatibility with monitors without explicit links.
        // BEXIA_RRHH_SEG07_EMPTY_SCOPE_FAIL_CLOSED
        if (!array_key_exists('linked_terminal_ids', $settings)) {
            return [
                'mode' => 'branch',
                'company_id' => $companyId,
                'branch_ids' => [$branchId],
                'terminal_branches' => [],
                'display_terminals' => [],
            ];
        }

        $scope = [
            'mode' => 'linked',
            'company_id' => $companyId,
            'branch_ids' => [],
            'terminal_branches' => [],
            'display_terminals' => [],
        ];

        // Invalid configuration must never expand access.
        if (
            !is_array($configured)
            || $configured === []
            || count($configured) > 100
        ) {
            return $scope;
        }

        $ids = [];

        foreach ($configured as $id) {
            if (
                !(is_int($id) || is_string($id))
                || !ctype_digit((string) $id)
                || (int) $id <= 0
            ) {
                return $scope;
            }

            $ids[] = (int) $id;
        }

        $terminals = AttendanceTerminal::query()
            ->where('company_id', $companyId)
            ->where('active', true)
            ->whereNull('blocked_at')
            ->whereNotNull('branch_id')
            ->whereIn('id', array_unique($ids))
            ->with('branch')
            ->get([
                'id',
                'company_id',
                'branch_id',
                'settings',
                'name',
                'code',
            ])
            ->keyBy('id');

        // BEXIA_RRHH_SEG07_ORDERED_SCOPE
        foreach (array_unique($ids) as $id) {
            $terminal = $terminals->get($id);

            if (!$terminal) {
                continue;
            }

            if (
                (int) $terminal->id === (int) $security->id
                || data_get(
                    $terminal->settings,
                    'terminal_type',
                    'attendance'
                ) !== 'attendance'
                || !$terminal->branch
                || (int) $terminal->branch->company_id !== $companyId
            ) {
                continue;
            }

            $scope['terminal_branches'][(int) $terminal->id] =
                (int) $terminal->branch_id;

            $scope['branch_ids'][] =
                (int) $terminal->branch_id;

            $scope['display_terminals'][] = [
                'id' => (int) $terminal->id,
                'name' => (string) $terminal->name,
                'code' => (string) $terminal->code,
                'branch' => (string) $terminal->branch->name,
                'position' => count($scope['display_terminals']) + 1,
            ];
        }

        $scope['branch_ids'] = array_values(
            array_unique($scope['branch_ids'])
        );

        sort($scope['branch_ids']);

        return $scope;
    }

    public static function applyToAttendances(
        Builder $query,
        array $scope
    ): Builder {
        $query
            ->where('company_id', $scope['company_id'])
            ->whereNotNull('clock_in_attendance_terminal_id')
            ->whereRaw(
                "clock_in_device_info::jsonb ->> 'physical_company_id' = ?",
                [(string) $scope['company_id']]
            );

        if ($scope['mode'] === 'branch') {
            return $query->whereRaw(
                "clock_in_device_info::jsonb ->> 'physical_branch_id' = ?",
                [(string) $scope['branch_ids'][0]]
            );
        }

        if ($scope['terminal_branches'] === []) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(
            function (Builder $outer) use ($scope): void {
                foreach (
                    $scope['terminal_branches'] as
                    $terminalId => $branchId
                ) {
                    $outer->orWhere(
                        function (Builder $inner) use (
                            $terminalId,
                            $branchId
                        ): void {
                            $inner
                                ->where(
                                    'clock_in_attendance_terminal_id',
                                    $terminalId
                                )
                                ->whereRaw(
                                    "clock_in_device_info::jsonb ->> 'physical_branch_id' = ?",
                                    [(string) $branchId]
                                );
                        }
                    );
                }
            }
        );
    }
}
