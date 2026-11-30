<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport"
      content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Bexia - Seguridad</title>
<style>
:root {
    font-family: system-ui, sans-serif;
    color: #172033;
    background: #f1f5f9;
}
* { box-sizing: border-box; }
body { margin: 0; }
header {
    background: #10213d;
    color: white;
    padding: 18px 22px;
}
header h1 { margin: 0; font-size: 25px; }
header p { margin: 5px 0 0; opacity: .8; }
main {
    max-width: 98vw;
    margin: auto;
    padding: 18px;
}
.toolbar {
    display: flex;
    gap: 12px;
    margin-bottom: 14px;
}
input {
    width: 100%;
    font: inherit;
    padding: 14px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
}
.status {
    background: white;
    padding: 14px;
    margin-bottom: 14px;
    border-radius: 10px;
}
.entry {
    background: white;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 10px;
    padding: 13px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}
.avatar {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    object-fit: cover;
    background: #e2e8f0;
}
.info { flex: 1; min-width: 0; }
.name {
    font-weight: 700;
    font-size: 18px;
}
.meta {
    font-size: 13px;
    color: #64748b;
    margin-top: 4px;
}
.tag {
    border-radius: 8px;
    background: #e2e8f0;
    padding: 8px;
    font-size: 12px;
    font-weight: 700;
    text-align: center;
}
.empty {
    padding: 28px;
    text-align: center;
    color: #64748b;
}
@media(max-width:600px) {
    .entry { gap: 10px; }
    .avatar { width: 44px; height: 44px; }
    .name { font-size: 15px; }
    .tag { font-size: 10px; }
}

.access-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 14px;
}
.access-counter {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 6px;
    text-align: center;
}
.access-counter strong {
    display: block;
    font-size: 27px;
}
.access-counter span {
    display: block;
    font-size: 12px;
    color: #475569;
}
.entry {
    border-left: 5px solid #94a3b8;
}
.entry.access-authorized {
    background: #f0fdf4;
    border-left-color: #16a34a;
}
.entry.access-hold,
.entry.access-denied {
    background: #fef2f2;
    border-left-color: #dc2626;
}
.entry.access-review {
    background: #fffbeb;
    border-left-color: #d97706;
}
.entry.access-not_evaluated {
    background: #f8fafc;
    border-left-color: #94a3b8;
}
.access-authorized .tag {
    color: #166534;
    background: #dcfce7;
}
.access-hold .tag,
.access-denied .tag {
    color: #991b1b;
    background: #fee2e2;
}
.access-review .tag {
    color: #92400e;
    background: #fef3c7;
}
.access-not_evaluated .tag {
    color: #475569;
    background: #e2e8f0;
}
.access-reason {
    color: #334155;
    margin-top: 5px;
    font-size: 13px;
    font-weight: 600;
}
.avatar-fallback {
    flex-shrink: 0;
    display: grid;
    place-items: center;
    font-size: 17px;
    font-weight: 700;
    color: #475569;
}
.avatar-fallback img {
    grid-area: 1 / 1;
}
.avatar-fallback span {
    grid-area: 1 / 1;
}
@media(max-width:600px) {
    .access-reason { font-size: 11px; }
    .access-counter strong { font-size: 23px; }
    .entry .tag { max-width: 96px; }
}

/* BEXIA_RRHH_SEG05_COMPARISON */
.comparison {
    background: white;
    border: 1px solid #cbd5e1;
    border-left: 6px solid #94a3b8;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 16px;
}
.comparison[hidden] {
    display: none !important;
}
.comparison.access-authorized {
    border-left-color: #16a34a;
    background: #f0fdf4;
}
.comparison.access-hold,
.comparison.access-denied {
    border-left-color: #dc2626;
    background: #fef2f2;
}
.comparison.access-review {
    border-left-color: #d97706;
    background: #fffbeb;
}
.comparison-title {
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 8px;
}
.comparison-name {
    text-align: center;
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 5px;
}
.comparison-meta {
    text-align: center;
    font-size: 14px;
    color: #475569;
}
.comparison-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 14px;
    margin: 15px 0;
}
.comparison-photo {
    min-width: 0;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: white;
    overflow: hidden;
}
.comparison-label {
    background: #334155;
    color: white;
    padding: 10px 5px;
    text-align: center;
    font-size: 13px;
    font-weight: 700;
}
.comparison-image {
    width: 100%;
    height: clamp(150px, 32vw, 340px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e2e8f0;
    overflow: hidden;
    position: relative;
}
.comparison-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.comparison-image img[hidden],
.comparison-image span[hidden] {
    display: none !important;
}
.comparison-image span {
    text-align: center;
    padding: 10px;
    font-size: 13px;
    color: #475569;
}
.comparison .tag {
    font-size: 20px;
    padding: 12px;
}
.comparison .access-reason {
    text-align: center;
}
.comparison-select {
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    background: white;
    padding: 7px 10px;
    cursor: pointer;
    font: inherit;
    font-size: 12px;
}
.comparison-select:hover {
    background: #e2e8f0;
}
@media(max-width:600px) {
    .comparison {
        padding: 12px;
    }
    .comparison-grid {
        gap: 7px;
    }
    .comparison-name {
        font-size: 21px;
    }
    .comparison-label {
        font-size: 11px;
    }
    .entry {
        flex-wrap: wrap;
    }
}


/* BEXIA_RRHH_SEG07_TERMINAL_PANELS */

.terminal-panel {
    margin-bottom: 18px;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 14px;
    background: #e8eef5;
}

.terminal-panel-title {
    font-size: 19px;
    font-weight: 800;
    color: #10213d;
    margin: 0 0 10px;
}

.terminal-panel .comparison {
    margin-bottom: 10px;
}

.terminal-panel-history {
    max-height: 310px;
    overflow-y: auto;
    overscroll-behavior: contain;
}

#entries.multi-terminal .comparison-image {
    height: clamp(120px, 22vh, 250px);
}

#entries.multi-terminal .comparison-name {
    font-size: 20px;
}

#entries.multi-terminal .comparison .tag {
    font-size: 16px;
}

#entries.multi-terminal .comparison-grid {
    margin: 8px 0;
}

.terminal-panel-empty {
    padding: 12px;
    text-align: center;
    color: #64748b;
    background: white;
    border-radius: 10px;
}


.terminal-history-details {
    margin-top: 8px;
}

.terminal-history-summary {
    cursor: pointer;
    color: #334155;
    font-weight: 700;
    padding: 10px;
    background: white;
    border-radius: 8px;
}

#entries.multi-terminal .comparison {
    padding: 10px;
}

#entries.multi-terminal .comparison-image {
    height: clamp(100px, 18vh, 210px);
}

#entries.multi-terminal .terminal-panel {
    margin-bottom: 12px;
}


/* BEXIA_RRHH_SEG07_RESPONSIVE_GRID */

#entries.multi-terminal {
    display: grid;
    grid-template-columns:
        repeat(auto-fit, minmax(min(100%, 420px), 1fr));
    align-items: start;
    gap: 12px;
    width: 100%;
    min-width: 0;
}

#entries.multi-terminal > * {
    grid-column: auto;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
}

#entries.multi-terminal img {
    max-width: 100%;
    object-fit: contain;
}


/* BEXIA_RRHH_SEG07_LARGER_PHOTOS_V2 */

/* Preserve responsive columns from LAYOUT13. */
#entries.multi-terminal {
    gap: 12px;
}

/* Enlarge only the primary comparison photographs. */
#entries.multi-terminal .comparison-image {
    width: 100%;
    height: clamp(190px, 36vh, 340px);
    max-height: none;
    min-width: 0;
    object-fit: contain;
}

#entries.multi-terminal .comparison-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    min-width: 0;
}

#entries.multi-terminal .terminal-panel {
    min-width: 0;
    margin-bottom: 0;
}

/* Preserve the full photographs on narrow screens. */
@media (max-width: 600px) {
    #entries.multi-terminal .comparison-image {
        height: clamp(150px, 28vh, 240px);
    }
}

</style>
</head>
<body>
<header>
    <h1>BEXIA | SEGURIDAD</h1>
    <p id="terminal">Validando terminal...</p>
</header>

<main>
    <div class="status" id="status">
        Conectando con Bexia...
    </div>

    <div class="status" id="connection"
         role="status" aria-live="polite">
        Iniciando conexion...
    </div>

    <section class="access-summary"
             aria-label="Resumen de entradas consultadas">
        <div class="access-counter">
            <strong id="count-authorized"
                    style="color:#15803d">0</strong>
            <span>Autorizados</span>
        </div>
        <div class="access-counter">
            <strong id="count-hold"
                    style="color:#dc2626">0</strong>
            <span>Retener / Denegar</span>
        </div>
        <div class="access-counter">
            <strong id="count-review"
                    style="color:#b45309">0</strong>
            <span>Revisar / Sin evaluar</span>
        </div>
    </section>


    <template id="comparison-template">
    <section data-comparison-id="comparison"
             class="comparison"
             aria-label="Comparacion fotografica"
             hidden>
        <div class="comparison-title" data-comparison-id="comparison-title">
            ULTIMO REGISTRO DE ENTRADA
        </div>
        <div class="comparison-name" data-comparison-id="comparison-name"></div>
        <div class="comparison-meta" data-comparison-id="comparison-meta"></div>
        <div class="comparison-grid">
            <div class="comparison-photo">
                <div class="comparison-label">
                    FOTO DE EXPEDIENTE
                </div>
                <div class="comparison-image">
                    <span data-comparison-id="comparison-avatar-message">
                        Sin fotografia de expediente
                    </span>
                    <img data-comparison-id="comparison-avatar"
                         alt="Fotografia de expediente"
                         hidden>
                </div>
            </div>
            <div class="comparison-photo">
                <div class="comparison-label">
                    FOTO DEL MARCAJE
                </div>
                <div class="comparison-image">
                    <span data-comparison-id="comparison-entry-message">
                        Sin fotografia de marcaje
                    </span>
                    <img data-comparison-id="comparison-entry"
                         alt="Fotografia del marcaje"
                         hidden>
                </div>
            </div>
        </div>
        <div class="tag" data-comparison-id="comparison-tag"></div>
        <div class="access-reason" data-comparison-id="comparison-reason"></div>
    </section>
    </template>

    <div class="toolbar">
        <input
            id="search"
            type="search"
            placeholder="Buscar en los registros mostrados"
            autocomplete="off"
        >
    </div>

    <div id="entries"></div>
</main>

<script>
(() => {
    'use strict';

    const uuidKey = 'bexia_attendance_terminal_uuid';
    const tokenKey = 'bexia_attendance_terminal_token';

    const statusEl = document.getElementById('status');
    const terminalEl = document.getElementById('terminal');
    const entriesEl = document.getElementById('entries');
    const searchEl = document.getElementById('search');

    let rows = [];
    let displayMode = 'branch';
    let displayTerminals = [];
    let loading = false;

    const realtimeEnabled = @json((bool) config('attendance_realtime.enabled'));
    const realtimeKey = @json(config('attendance_realtime.key'));
    const csrfToken = @json(csrf_token());

    const connectionEl = document.getElementById('connection');

    let socket = null;
    let connected = false;
    let retryTimer = null;
    let retryDelay = 3000;
    let authTimer = null;
    let heartbeatTimer = null;
    // BEXIA_RRHH_SEG07_REALTIME_MULTI_CHANNEL
    const requestedChannels = new Set();
    const subscribedChannels = new Set();

    // BEXIA_RRHH_SEG07_REALTIME_SCOPE_RECONCILIATION
    let expectedChannels = null;

    function reconcileRealtimeChannels(channels) {
        if (!Array.isArray(channels)) return;

        expectedChannels = new Set(channels);

        if (expectedChannels.size === 0) {
            stopRealtime();

            connectionState(
                'Sin terminales vinculadas disponibles',
                '#b45309'
            );

            return;
        }

        if (
            socket &&
            requestedChannels.size > 0 &&
            (
                requestedChannels.size !== expectedChannels.size ||
                [...requestedChannels].some(
                    channel => !expectedChannels.has(channel)
                )
            )
        ) {
            stopRealtime();
        }

        if (!socket && !retryTimer) {
            connectRealtime();
        }
    }

    let refreshGeneration = 0;
    let refreshAbort = null;
    let refreshTimer = null;
    let lastRefresh = 0;
    let pendingRefresh = false;
    let terminalDenied = false;

    function credentials() {
        return {
            uuid: localStorage.getItem(uuidKey),
            token: localStorage.getItem(tokenKey)
        };
    }

    function connectionState(message, color) {
        connectionEl.textContent = message;
        connectionEl.style.color = color;
    }

    function clearRealtimeTimers() {
        clearTimeout(authTimer);
        clearTimeout(heartbeatTimer);
        authTimer = null;
        heartbeatTimer = null;
    }

    function stopRealtime() {
        connected = false;
        requestedChannels.clear();
        subscribedChannels.clear();

        clearTimeout(retryTimer);
        retryTimer = null;

        clearRealtimeTimers();

        const previous = socket;
        socket = null;

        if (previous) {
            previous.onclose = null;
            previous.onmessage = null;
            previous.close();
        }
    }

    function scheduleRefresh() {
        pendingRefresh = true;

        if (loading || refreshTimer || document.hidden) {
            return;
        }

        const delay = Math.max(
            0,
            2500 - (Date.now() - lastRefresh)
        );

        refreshTimer = setTimeout(() => {
            refreshTimer = null;

            if (loading || document.hidden) {
                return;
            }

            pendingRefresh = false;
            lastRefresh = Date.now();

            refresh();
        }, delay);
    }

    function scheduleReconnect() {
        if (
            retryTimer ||
            terminalDenied ||
            !realtimeEnabled ||
            document.hidden
        ) {
            return;
        }

        retryTimer = setTimeout(() => {
            retryTimer = null;
            connectRealtime();
        }, retryDelay);

        retryDelay = Math.min(
            retryDelay * 2,
            60000
        );
    }

    function touchHeartbeat(ws) {
        clearTimeout(heartbeatTimer);

        heartbeatTimer = setTimeout(() => {
            if (socket === ws) {
                ws.close();
            }
        }, 100000);
    }

    async function authorizeSocket(ws, socketId) {
        const {uuid, token} = credentials();

        const response = await fetch(
            '/asistencia/seguridad/realtime/auth',
            {
                method: 'POST',
                credentials: 'same-origin',
                cache: 'no-store',
                signal: AbortSignal.timeout(10000),
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Bexia-Terminal-UUID': uuid,
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    socket_id: socketId
                })
            }
        );

        if (socket !== ws) {
            return;
        }

        if (
            response.status === 401 ||
            response.status === 403
        ) {
            invalidateRefresh();
            terminalDenied = true;
            rows = [];
            displayTerminals = [];
            displayMode = 'linked';
            render();
            stopRealtime();

            connectionState(
                'Terminal no autorizada',
                '#dc2626'
            );

            return;
        }

        if (!response.ok) {
            throw new Error('Authorization failed');
        }

        const data = await response.json();

        if (socket !== ws) {
            return;
        }

        const channels = Array.isArray(data.channels)
            ? data.channels
            : [{channel: data.channel, auth: data.auth}];

        if (channels.length > 100) {
            throw new Error('Invalid channel count');
        }

        requestedChannels.clear();
        subscribedChannels.clear();

        for (const item of channels) {
            if (
                !item ||
                !/^private-attendance\.security\.\d+\.\d+$/
                    .test(item.channel || '') ||
                typeof item.auth !== 'string' ||
                requestedChannels.has(item.channel)
            ) {
                throw new Error('Invalid authorization');
            }

            requestedChannels.add(item.channel);
        }

        if (requestedChannels.size === 0) {
            stopRealtime();

            connectionState(
                'Sin terminales vinculadas disponibles',
                '#b45309'
            );

            expectedChannels = new Set();
            return;
        }

        for (const item of channels) {
            ws.send(JSON.stringify({
                event: 'pusher:subscribe',
                data: {
                    channel: item.channel,
                    auth: item.auth
                }
            }));
        }
    }


    function connectRealtime() {
        if (
            !realtimeEnabled ||
            !realtimeKey ||
            (expectedChannels && expectedChannels.size === 0) ||
            navigator.onLine === false ||
            terminalDenied ||
            document.hidden ||
            location.protocol !== 'https:' ||
            socket
        ) {
            return;
        }

        const {uuid, token} = credentials();

        if (!uuid || !token) {
            return;
        }

        connectionState(
            'Conectando en tiempo real...',
            '#64748b'
        );

        const url =
            `wss://${location.host}/asistencia/ws/app/` +
            encodeURIComponent(realtimeKey) +
            '?protocol=7&client=js&version=8.4.0&flash=false';

        const ws = new WebSocket(url);
        socket = ws;

        authTimer = setTimeout(() => {
            if (socket === ws && !connected) {
                ws.close();
            }
        }, 15000);

        ws.onopen = () => touchHeartbeat(ws);

        ws.onmessage = async message => {
            if (socket !== ws) {
                return;
            }

            touchHeartbeat(ws);

            try {
                const event = JSON.parse(message.data);

                if (
                    event.event ===
                    'pusher:connection_established'
                ) {
                    const data =
                        typeof event.data === 'string'
                            ? JSON.parse(event.data)
                            : event.data;

                    await authorizeSocket(
                        ws,
                        data.socket_id
                    );

                } else if (
                    event.event ===
                    'pusher_internal:subscription_succeeded' ||
                    event.event ===
                    'pusher:subscription_succeeded'
                ) {
                    if (
                        !requestedChannels.has(event.channel)
                    ) {
                        ws.close();
                        return;
                    }

                    if (subscribedChannels.has(event.channel)) {
                        return;
                    }

                    subscribedChannels.add(event.channel);

                    if (
                        subscribedChannels.size
                        !== requestedChannels.size
                    ) {
                        return;
                    }

                    connected = true;
                    retryDelay = 3000;

                    clearTimeout(authTimer);

                    connectionState(
                        'Conectado en tiempo real',
                        '#15803d'
                    );

                    scheduleRefresh();

                    // Renovar autorizacion del canal.
                    authTimer = setTimeout(() => {
                        if (socket === ws) {
                            ws.close();
                        }
                    }, 300000);

                } else if (
                    event.event === 'attendance.entry.created' &&
                    subscribedChannels.has(event.channel) &&
                    connected
                ) {
                    scheduleRefresh();

                } else if (
                    event.event === 'pusher:ping'
                ) {
                    ws.send(JSON.stringify({
                        event: 'pusher:pong',
                        data: {}
                    }));

                } else if (
                    event.event === 'pusher:error'
                ) {
                    ws.close();
                }

            } catch (_) {
                ws.close();
            }
        };

        ws.onerror = () => {
            if (socket === ws) {
                ws.close();
            }
        };

        ws.onclose = () => {
            if (socket !== ws) {
                return;
            }

            socket = null;
            connected = false;
            requestedChannels.clear();
        subscribedChannels.clear();

            clearRealtimeTimers();

            connectionState(
                'Sin WebSocket · Consulta de respaldo',
                '#b45309'
            );

            scheduleReconnect();
        };
    }


    function element(tag, cls, value) {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (value !== undefined) node.textContent = value;
        return node;
    }

    const accessLabels = Object.freeze({
        authorized: 'AUTORIZADO',
        hold: 'RETENER',
        denied: 'DENEGADO',
        review: 'REVISAR',
        not_evaluated: 'SIN EVALUAR'
    });

    function accessStatus(row) {
        const value = String(row.access_status || '');

        return Object.prototype.hasOwnProperty.call(
            accessLabels,
            value
        ) ? value : 'review';
    }



    // BEXIA_RRHH_SEG07_INDEPENDENT_COMPARISON
    function createComparisonPanel(panel) {
    // BEXIA_RRHH_SEG05_COMPARISON_START
    const comparisonEl = panel.querySelector(
        '[data-comparison-id="comparison"]'
    );

    function photoElement(id) {
        return comparisonEl.querySelector(
            '[data-comparison-id="' + id + '"]'
        );
    }

    let comparisonSelected = null;
    let comparisonLatest = null;
    let comparisonKey = null;
    let comparisonSequence = 0;
    let comparisonAbort = null;
    let comparisonObjectUrl = null;

    function clearComparisonPhotos() {
        comparisonSequence++;
        comparisonKey = null;

        if (comparisonAbort) {
            comparisonAbort.abort();
            comparisonAbort = null;
        }

        for (const id of [
            'comparison-avatar',
            'comparison-entry'
        ]) {
            const img = photoElement(id);

            img.onload = null;
            img.onerror = null;
            img.hidden = true;
            img.removeAttribute('src');
        }

        if (comparisonObjectUrl) {
            URL.revokeObjectURL(comparisonObjectUrl);
            comparisonObjectUrl = null;
        }
    }

    function comparisonImage(
        id,
        messageId,
        url,
        sequence,
        missing
    ) {
        const previous = photoElement(id);
        const img = previous.cloneNode(false);

        img.removeAttribute('src');
        previous.replaceWith(img);

        const message = photoElement(messageId);

        img.hidden = true;
        message.hidden = false;

        if (!url) {
            message.textContent = missing;
            return;
        }

        message.textContent = 'Cargando fotografia...';

        img.onload = () => {
            if (sequence !== comparisonSequence) return;

            img.hidden = false;
            message.hidden = true;
        };

        img.onerror = () => {
            if (sequence !== comparisonSequence) return;

            img.hidden = true;
            message.hidden = false;
            message.textContent = missing;
            comparisonKey = null;
        };

        img.src = url;
    }

    async function loadComparisonEntry(row, sequence) {
        const message = photoElement(
            'comparison-entry-message'
        );

        message.hidden = false;

        if (!row.has_entry_photo) {
            message.textContent = 'Sin fotografia de marcaje';
            return;
        }

        message.textContent = 'Cargando fotografia...';

        const controller = new AbortController();
        comparisonAbort = controller;

        const timeout = setTimeout(
            () => controller.abort(),
            10000
        );

        try {
            const {uuid, token} = credentials();

            if (!uuid || !token) {
                throw new Error('Missing credentials');
            }

            const id = String(row.id);

            if (!/^\d+$/.test(id)) {
                throw new Error('Invalid record');
            }

            const response = await fetch(
                '/asistencia/seguridad/entradas/'
                    + encodeURIComponent(id) + '/foto',
                {
                    headers: {
                        'Accept': 'image/jpeg,image/png,image/webp',
                        'X-Bexia-Terminal-UUID': uuid,
                        'Authorization': `Bearer ${token}`
                    },
                    cache: 'no-store',
                    credentials: 'same-origin',
                    redirect: 'error',
                    signal: controller.signal
                }
            );

            if (sequence !== comparisonSequence) return;

            if ([401, 403].includes(response.status)) {
                invalidateRefresh();
                rows = [];
                displayTerminals = [];
                displayMode = 'linked';
                terminalDenied = true;
                stopRealtime();
                render();

                connectionState(
                    'Terminal no autorizada',
                    '#dc2626'
                );

                return;
            }

            if (!response.ok) {
                throw new Error('Photo unavailable');
            }

            const blob = await response.blob();

            if (sequence !== comparisonSequence) return;

            if (
                !['image/jpeg','image/png','image/webp']
                    .includes(blob.type)
            ) {
                throw new Error('Invalid photo');
            }

            comparisonObjectUrl = URL.createObjectURL(blob);

            comparisonImage(
                'comparison-entry',
                'comparison-entry-message',
                comparisonObjectUrl,
                sequence,
                'Fotografia de marcaje no disponible'
            );

        } catch (_) {
            if (sequence !== comparisonSequence) return;

            message.textContent =
                'Fotografia de marcaje no disponible';

            comparisonKey = null;

        } finally {
            clearTimeout(timeout);

            if (comparisonAbort === controller) {
                comparisonAbort = null;
            }
        }
    }

    function renderComparison(groupRows) {
        if (groupRows.length === 0) {
            clearComparisonPhotos();

            comparisonKey = null;
            comparisonLatest = null;
            comparisonSelected = null;
            comparisonEl.hidden = true;

            return;
        }

        const latest = String(groupRows[0].id);

        if (latest !== comparisonLatest) {
            comparisonLatest = latest;
            comparisonSelected = latest;
        }

        const row = groupRows.find(
            item => String(item.id) === comparisonSelected
        ) || groupRows[0];

        comparisonSelected = String(row.id);

        const state = accessStatus(row);

        comparisonEl.className =
            'comparison access-' + state;

        comparisonEl.hidden = false;

        photoElement(
            'comparison-title'
        ).textContent = comparisonSelected === latest
            ? 'ULTIMO REGISTRO DE ENTRADA'
            : 'REGISTRO SELECCIONADO';

        photoElement(
            'comparison-name'
        ).textContent = row.name || '';

        photoElement(
            'comparison-meta'
        ).textContent = [
            row.employee_number,
            row.department,
            row.clock_in
        ].filter(Boolean).join(' · ');

        photoElement(
            'comparison-tag'
        ).textContent = accessLabels[state];

        photoElement(
            'comparison-reason'
        ).textContent =
            row.access_reason || 'Verificar decision de acceso';

        const key = JSON.stringify([
            row.id,
            row.photo,
            row.has_entry_photo
        ]);

        if (comparisonKey === key) return;

        clearComparisonPhotos();

        comparisonKey = key;

        const sequence = comparisonSequence;

        let avatarUrl = null;

        if (row.photo) {
            try {
                const url = new URL(
                    row.photo,
                    location.origin
                );

                if (
                    url.origin === location.origin
                    && ['http:', 'https:']
                        .includes(url.protocol)
                ) {
                    avatarUrl = url.href;
                }
            } catch (_) {}
        }

        comparisonImage(
            'comparison-avatar',
            'comparison-avatar-message',
            avatarUrl,
            sequence,
            'Sin fotografia de expediente'
        );

        loadComparisonEntry(row, sequence);
    }



        return {
            update: renderComparison,

            select(id, groupRows) {
                comparisonSelected = String(id);
                renderComparison(groupRows);

                comparisonEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            },

            dispose: clearComparisonPhotos
        };
    }

    const terminalPanels = new Map();

    function removePanel(key) {
        const item = terminalPanels.get(key);

        if (!item) return;

        item.comparison.dispose();
        item.root.remove();

        terminalPanels.delete(key);
    }

    function clearPanels() {
        for (const key of [...terminalPanels.keys()]) {
            removePanel(key);
        }
    }

    function currentGroups() {
        if (displayMode !== 'linked') {
            return [{
                key: 'legacy',
                name: '',
                rows: rows
            }];
        }

        return displayTerminals.map(terminal => ({
            key: String(terminal.id),
            name: terminal.name || terminal.code || 'Terminal',
            rows: rows.filter(row =>
                String(row.source_terminal_id) === String(terminal.id)
            )
        }));
    }

    function synchronizePanels(groups) {
        const valid = new Set(groups.map(group => group.key));

        for (const key of [...terminalPanels.keys()]) {
            if (!valid.has(key)) {
                removePanel(key);
            }
        }

        entriesEl.classList.toggle(
            'multi-terminal',
            displayMode === 'linked' && groups.length > 1
        );

        groups.forEach((group, index) => {
            let item = terminalPanels.get(group.key);

            if (!item) {
                const root = element('section', 'terminal-panel');
                const title = element('h2', 'terminal-panel-title');
                const empty = element(
                    'div',
                    'terminal-panel-empty',
                    'Sin registros de entrada'
                );

                const template = document.getElementById(
                    'comparison-template'
                );

                const history = element(
                    'div',
                    'terminal-panel-history'
                );

                // BEXIA_RRHH_SEG07_COLLAPSIBLE_HISTORY
                const details = element(
                    'details',
                    'terminal-history-details'
                );

                const summary = element(
                    'summary',
                    'terminal-history-summary',
                    'Historial de entradas'
                );

                details.open = groups.length <= 1;

                details.append(summary, history);

                root.append(
                    title,
                    template.content.cloneNode(true),
                    empty,
                    details
                );

                item = {
                    root,
                    title,
                    empty,
                    history,
                    details,
                    summary,
                    historyKey: null,
                    comparison: createComparisonPanel(root)
                };

                terminalPanels.set(group.key, item);
            }

            item.title.textContent = group.name;
            item.title.hidden = !group.name;
            item.empty.hidden = group.rows.length > 0;

            item.summary.textContent =
                `Historial de entradas (${group.rows.length})`;

            if (groups.length === 1) {
                item.details.open = true;
            }

            item.comparison.update(group.rows);

            const previous = entriesEl.children[index];

            if (previous !== item.root) {
                entriesEl.insertBefore(
                    item.root,
                    previous || null
                );
            }
        });
    }

    window.addEventListener('pagehide', clearPanels);

    // BEXIA_RRHH_SEG05_COMPARISON_END

    function render() {
        if (rows.length === 0 && terminalDenied) {
            clearPanels();
        }

        const groups = terminalDenied ? [] : currentGroups();

        synchronizePanels(groups);

        const counters = {
            authorized: 0,
            hold: 0,
            review: 0
        };

        rows.forEach(row => {
            const status = accessStatus(row);

            if (status === 'authorized') {
                counters.authorized++;
            } else if (
                status === 'hold' ||
                status === 'denied'
            ) {
                counters.hold++;
            } else {
                counters.review++;
            }
        });

        Object.keys(counters).forEach(key => {
            document.getElementById(
                'count-' + key
            ).textContent = String(counters[key]);
        });

        const search = searchEl.value
            .trim()
            .toLocaleLowerCase();

        const filtered = rows.filter(row =>
            [
                row.name,
                row.employee_number,
                row.department
            ].some(value =>
                String(value || '')
                    .toLocaleLowerCase()
                    .includes(search)
            )
        );

        const visibleIds = new Set(
            filtered.map(row => String(row.id))
        );

        groups.forEach(group => {
            const item = terminalPanels.get(group.key);

            if (!item) return;

            const visibleRows = group.rows.filter(row =>
                visibleIds.has(String(row.id))
            );

            // BEXIA_RRHH_SEG07_HISTORY_RENDER_CACHE
            const historyKey = JSON.stringify([
                search,
                visibleRows
            ]);

            if (item.historyKey === historyKey) {
                return;
            }

            const previousScroll = item.history.scrollTop;

            item.history.replaceChildren();

            if (visibleRows.length === 0 && search) {
                item.history.appendChild(
                    element(
                        'div',
                        'empty',
                        'No hay entradas que coincidan.'
                    )
                );
            }

            visibleRows.forEach(row => {
            const state = accessStatus(row);

            const card = element(
                'div',
                'entry access-' + state
            );

            const avatarWrap = element(
                'div',
                'avatar avatar-fallback'
            );

            const initials = String(row.name || '?')
                .trim()
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(part => part.charAt(0).toUpperCase())
                .join('');

            const fallback = element(
                'span',
                '',
                initials || '?'
            );

            const avatar = element('img', 'avatar');

            avatar.hidden = true;

            avatar.addEventListener('load', () => {
                avatar.hidden = false;
                fallback.hidden = true;
            });

            avatar.addEventListener('error', () => {
                avatar.hidden = true;
                fallback.hidden = false;
            });

            avatarWrap.append(fallback, avatar);

            // Solo se admiten fotografias servidas por Bexia.
            if (row.photo) {
                try {
                    const url = new URL(row.photo, location.origin);
                    if (
                        url.origin === location.origin &&
                        ['http:', 'https:'].includes(url.protocol)
                    ) {
                        avatar.src = url.href;
                    }
                } catch (_) {}
            }

            avatar.alt = 'Fotografia del empleado';

            const info = element('div', 'info');
            info.appendChild(
                element('div', 'name', row.name)
            );

            info.appendChild(
                element(
                    'div',
                    'meta',
                    `${row.employee_number || 'Sin numero'} · ` +
                    `${row.department || 'Sin departamento'} · ` +
                    `${row.clock_in || 'Sin hora'}`
                )
            );

            info.appendChild(
                element(
                    'div',
                    'access-reason',
                    row.access_reason ||
                        'Verificar decision de acceso'
                )
            );

            const tag = element(
                'div',
                'tag',
                accessLabels[state]
            );

            const compareButton = element(
                'button',
                'comparison-select',
                'Comparar fotos'
            );

            compareButton.type = 'button';

            compareButton.addEventListener('click', () => {
                item.comparison.select(
                    row.id,
                    group.rows
                );
            });

            card.append(
                avatarWrap,
                info,
                tag,
                compareButton
            );
            item.history.appendChild(card);
            });

            item.history.scrollTop = previousScroll;
            item.historyKey = historyKey;
        });
    }

    // BEXIA_RRHH_SEG07_REFRESH_GENERATION
    function invalidateRefresh() {
        refreshGeneration++;

        if (refreshAbort) {
            refreshAbort.abort();
            refreshAbort = null;
        }
    }

    async function refresh() {
        if (loading || document.hidden) return;
        loading = true;

        const generation = refreshGeneration;
        const controller = new AbortController();
        refreshAbort = controller;

        const timeout = setTimeout(
            () => controller.abort(),
            10000
        );

        try {
            const uuid = localStorage.getItem(uuidKey);
            const token = localStorage.getItem(tokenKey);

            if (!uuid || !token) {
                rows = [];
                displayTerminals = [];
                displayMode = 'linked';
                render();
                stopRealtime();
                statusEl.textContent =
                    'Tablet no vinculada. Vincular desde /asistencia/kiosco.';
                return;
            }

            const response = await fetch(
                '/asistencia/seguridad/entradas',
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Bexia-Terminal-UUID': uuid,
                        'Authorization': `Bearer ${token}`
                    },
                    cache: 'no-store',
                    signal: controller.signal
                }
            );

            const data = await response.json();

            if (
                generation !== refreshGeneration ||
                controller.signal.aborted ||
                uuid !== credentials().uuid ||
                token !== credentials().token ||
                navigator.onLine === false
            ) {
                return;
            }

            if (!response.ok || !data.ok) {
                if (
                    response.status === 401 ||
                    response.status === 403
                ) {
                    terminalDenied = true;
                    stopRealtime();
                    connectionState(
                        'Terminal no autorizada',
                        '#dc2626'
                    );
                }

                rows = [];
                displayTerminals = [];
                displayMode = 'linked';
                render();
                statusEl.textContent =
                    data.message || 'Terminal no autorizada.';
                return;
            }

            terminalDenied = false;

            reconcileRealtimeChannels(
                data.realtime_channels
            );

            if (!socket && !retryTimer) {
                connectRealtime();
            }

            const terminal = data.terminal || {};

            terminalEl.textContent = [
                terminal.name,
                terminal.company,
                terminal.branch
            ].filter(Boolean).join(' · ');

            displayMode = data.display_mode === 'linked'
                ? 'linked'
                : 'branch';

            displayTerminals = Array.isArray(data.display_terminals)
                ? data.display_terminals
                : [];

            rows = Array.isArray(data.entries)
                ? data.entries
                : [];

            statusEl.textContent =
                `${rows.length} entradas consultadas · ` +
                'Resumen de los registros consultados';

            render();
        } catch (_) {
            if (generation !== refreshGeneration) {
                return;
            }

            rows = [];
            displayTerminals = [];
            displayMode = 'linked';
            render();

            statusEl.textContent =
                'No se pudo conectar. Reintentando...';
        } finally {
            clearTimeout(timeout);

            if (refreshAbort === controller) {
                refreshAbort = null;
            }

            loading = false;

            if (pendingRefresh) {
                scheduleRefresh();
            }
        }
    }

    searchEl.addEventListener('input', render);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) {
            scheduleRefresh();
            connectRealtime();
        } else {
            stopRealtime();
        }
    });

    window.addEventListener('online', () => {
        scheduleRefresh();
        connectRealtime();
    });

    window.addEventListener('offline', () => {
        invalidateRefresh();
        stopRealtime();
        rows = [];
        displayTerminals = [];
        displayMode = 'linked';
        render();

        connectionState(
            'Sin conexion a Internet',
            '#dc2626'
        );
    });

    window.addEventListener('pagehide', () => {
        invalidateRefresh();
        stopRealtime();
        rows = [];
        displayTerminals = [];
        displayMode = 'linked';
        clearPanels();
    });

    window.addEventListener('pageshow', event => {
        if (event.persisted) {
            scheduleRefresh();
        }
    });

    window.addEventListener('storage', event => {
        if (
            event.key === uuidKey ||
            event.key === tokenKey
        ) {
            invalidateRefresh();
            expectedChannels = null;
            stopRealtime();
            rows = [];
            displayTerminals = [];
            displayMode = 'linked';
            render();
            terminalDenied = false;
            scheduleRefresh();
            connectRealtime();
        }
    });

    refresh().then(connectRealtime);

    // Respaldo y revalidacion de permisos.
    setInterval(() => {
        if (!connected) {
            scheduleRefresh();
        }
    }, 30000);

    // Revalidacion aun cuando WebSocket este activo.
    setInterval(() => {
        if (connected) {
            scheduleRefresh();
        }
    }, 60000);

    if (!realtimeEnabled) {
        connectionState(
            'Modo consulta de respaldo',
            '#64748b'
        );
    }
})();
</script>
</body>
</html>
