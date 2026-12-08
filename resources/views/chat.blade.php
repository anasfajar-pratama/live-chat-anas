<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>Live Chat — Realtime</title>
    <style>
        :root {
            --bg: #080d17;
            --panel: #0f172a;
            --panel-soft: #131f36;
            --line: #22304a;
            --line-soft: #1b2740;
            --text: #e6edf7;
            --text-dim: #c3d4ec;
            --muted: #94a7c0;
            --faint: #6b7f9c;
            --accent: #3b82f6;
            --accent-soft: rgba(59, 130, 246, .16);
            --ok: #4ade80;
            --err: #fca5a5;
            color-scheme: dark;
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }

        body {
            margin: 0;
            padding: 24px;
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(1100px 560px at 12% -12%, #17294a 0%, transparent 60%),
                radial-gradient(900px 480px at 100% -5%, #132038 0%, transparent 55%),
                var(--bg);
            display: grid;
            place-items: center;
            -webkit-font-smoothing: antialiased;
        }

        .app {
            width: min(100%, 880px);
            height: min(100%, 860px);
            display: grid;
            grid-template-rows: auto auto 1fr auto auto;
            background: linear-gradient(180deg, #101a2d, #0c1424);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            box-shadow:
                0 30px 80px -32px rgba(0, 0, 0, .9),
                inset 0 1px 0 rgba(255, 255, 255, .03);
        }

        /* ---------- Top bar ---------- */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--line-soft);
            background: rgba(19, 31, 54, .5);
        }
        .brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .brand-mark {
            width: 38px; height: 38px;
            flex: 0 0 auto;
            display: grid; place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            box-shadow: 0 10px 22px -10px rgba(59, 130, 246, .9);
        }
        .brand-mark svg { width: 19px; height: 19px; stroke: #fff; }
        .brand h1 { margin: 0; font-size: 15px; font-weight: 600; letter-spacing: .2px; }
        .brand p { margin: 2px 0 0; font-size: 12px; color: var(--muted); }

        #status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            max-width: 46%;
            padding: 6px 12px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--muted);
            background: #1b2740;
            border: 1px solid var(--line);
            border-radius: 999px;
            transition: color .15s, background .15s, border-color .15s;
        }
        #status::before {
            content: "";
            flex: 0 0 auto;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: currentColor;
        }
        #status.online { color: var(--ok); background: rgba(34, 197, 94, .1); border-color: rgba(34, 197, 94, .32); }
        #status.offline { color: var(--err); background: rgba(248, 113, 113, .1); border-color: rgba(248, 113, 113, .32); }

        /* ---------- Controls ---------- */
        .controls {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 12px;
            align-items: end;
            padding: 16px 22px;
            border-bottom: 1px solid var(--line-soft);
        }
        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .7px;
            text-transform: uppercase;
            color: var(--muted);
        }

        select, input, button {
            width: 100%;
            font: inherit;
            font-size: 13.5px;
            color: var(--text);
            background: #0b1424;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 12px;
            outline: none;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }
        select { appearance: none; padding-right: 32px; cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a7c0' stroke-width='2' stroke-linecap='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }
        select:focus, input:focus, button:focus-visible {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        button {
            width: auto;
            cursor: pointer;
            font-weight: 600;
            white-space: nowrap;
            background: linear-gradient(180deg, #3b82f6, #2563eb);
            border-color: #2563eb;
            box-shadow: 0 10px 20px -12px rgba(59, 130, 246, .95);
        }
        button:hover:not(:disabled) { filter: brightness(1.08); }
        button:disabled { opacity: .45; cursor: not-allowed; box-shadow: none; filter: none; }
        button.ghost {
            background: transparent;
            border-color: var(--line);
            box-shadow: none;
            color: var(--text);
            padding-inline: 18px;
        }
        button.ghost:hover:not(:disabled) { background: #16223a; border-color: #2c3d5c; filter: none; }

        /* ---------- Messages ---------- */
        .messages {
            overflow-y: auto;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            scrollbar-width: thin;
            scrollbar-color: #2a3b5a transparent;
        }
        .messages::-webkit-scrollbar { width: 10px; }
        .messages::-webkit-scrollbar-thumb {
            background: #2a3b5a;
            border: 3px solid transparent;
            border-radius: 999px;
            background-clip: content-box;
        }

        .msg { display: flex; align-items: flex-start; gap: 10px; }
        .msg .avatar {
            flex: 0 0 auto;
            width: 32px; height: 32px;
            display: grid; place-items: center;
            font-size: 12.5px;
            font-weight: 700;
            color: #b9cbe6;
            background: #1e2c47;
            border: 1px solid #2b3d5c;
            border-radius: 50%;
            user-select: none;
        }
        .bubble {
            max-width: min(72%, 520px);
            padding: 9px 13px;
            background: #152136;
            border: 1px solid var(--line-soft);
            border-radius: 14px 14px 14px 4px;
        }
        .meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 4px;
            font-size: 11px;
            color: var(--muted);
        }
        .meta .name { color: var(--text-dim); font-weight: 600; }
        .meta .tag {
            padding: 1px 6px;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--ok);
            background: rgba(34, 197, 94, .12);
            border: 1px solid rgba(34, 197, 94, .3);
            border-radius: 999px;
        }
        .body {
            font-size: 13.5px;
            line-height: 1.5;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .msg.mine { flex-direction: row-reverse; }
        .msg.mine .avatar { color: #bfdbfe; background: #1d3b6b; border-color: #2b4b80; }
        .msg.mine .bubble {
            background: linear-gradient(180deg, rgba(59, 130, 246, .22), rgba(37, 99, 235, .14));
            border-color: rgba(59, 130, 246, .35);
            border-radius: 14px 14px 4px 14px;
        }
        .msg.received:not(.mine) .bubble { box-shadow: inset 0 0 0 1px rgba(34, 197, 94, .28); }

        .empty {
            margin: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }
        .empty strong { font-size: 14px; font-weight: 600; color: var(--text-dim); }

        .hint {
            margin: 0;
            padding: 0 22px 12px;
            font-size: 11.5px;
            line-height: 1.5;
            color: var(--faint);
        }

        /* ---------- Composer ---------- */
        .composer {
            display: flex;
            gap: 10px;
            padding: 14px 22px 18px;
            border-top: 1px solid var(--line-soft);
            background: rgba(19, 31, 54, .45);
        }
        .composer input { flex: 1; width: auto; }

        @media (max-width: 640px) {
            body { padding: 0; }
            .app {
                width: 100%;
                height: 100dvh;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }
            .topbar, .messages, .composer { padding-left: 16px; padding-right: 16px; }
            .controls { grid-template-columns: 1fr 1fr; padding: 14px 16px; }
            .controls button { grid-column: 1 / -1; width: 100%; }
            .hint { padding-left: 16px; padding-right: 16px; }
            .bubble { max-width: 82%; }
            #status { max-width: 42%; }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="topbar">
        <div class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 0 1-3.9-.9L3 21l1.9-5.6a8.5 8.5 0 0 1-.9-3.9A8.38 8.38 0 0 1 12.5 3 8.38 8.38 0 0 1 21 11.5z"/>
                </svg>
            </span>
            <div>
                <h1>Live Chat</h1>
                <p>Laravel Reverb · realtime broadcast</p>
            </div>
        </div>
        <span id="status">disconnected</span>
    </header>

    <section class="controls">
        <label class="field">User
            <select id="user"></select>
        </label>
        <label class="field">Room
            <select id="room"></select>
        </label>
        <button class="ghost" id="subscribe">Subscribe room</button>
    </section>

    <main id="messages" class="messages" aria-live="polite">
        <div class="empty">
            <strong>Belum ada percakapan</strong>
            <span>Pilih user dan room, lalu klik <em>Subscribe room</em>.</span>
        </div>
    </main>

    <p class="hint">Buka halaman ini di dua tab, subscribe ke room yang sama, lalu kirim pesan — keduanya menerima broadcast secara instan.</p>

    <footer class="composer">
        <input id="body" placeholder="Type a message and press Enter..." autocomplete="off" disabled>
        <button id="send" disabled>Send</button>
    </footer>
</div>

<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script>
    const messagesEl = document.getElementById('messages');
    const userEl = document.getElementById('user');
    const roomEl = document.getElementById('room');
    const statusEl = document.getElementById('status');
    const bodyEl = document.getElementById('body');
    const sendBtn = document.getElementById('send');
    const subscribeBtn = document.getElementById('subscribe');

    let pusher = null;
    let channel = null;

    const api = async (path, options = {}) => {
        const res = await fetch('/api' + path, {
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            ...options,
        });
        if (!res.ok) throw new Error((await res.json()).message || 'Request failed');
        return res.json();
    };

    const setStatus = (text, className = '') => {
        statusEl.textContent = text;
        statusEl.className = className;
    };

    const showEmpty = (title, subtitle) => {
        messagesEl.innerHTML = '';
        const empty = document.createElement('div');
        empty.className = 'empty';
        const strong = document.createElement('strong');
        strong.textContent = title;
        const span = document.createElement('span');
        span.textContent = subtitle;
        empty.append(strong, span);
        messagesEl.appendChild(empty);
    };

    let messages = [];

    const buildMessage = ({ data: msg, received }) => {
        const name = msg.user?.name ?? 'User ' + msg.user_id;
        const mine = String(msg.user_id) === String(userEl.value);
        const time = msg.created_at
            ? new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
            : '';

        const el = document.createElement('div');
        el.className = 'msg' + (mine ? ' mine' : '') + (received ? ' received' : '');

        const avatar = document.createElement('div');
        avatar.className = 'avatar';
        avatar.textContent = name.trim().charAt(0).toUpperCase();

        const bubble = document.createElement('div');
        bubble.className = 'bubble';

        const meta = document.createElement('div');
        meta.className = 'meta';
        const nameEl = document.createElement('span');
        nameEl.className = 'name';
        nameEl.textContent = name;
        const timeEl = document.createElement('time');
        timeEl.textContent = '· ' + time;
        meta.append(nameEl, timeEl);

        if (received) {
            const tag = document.createElement('span');
            tag.className = 'tag';
            tag.textContent = 'live';
            meta.appendChild(tag);
        }

        const body = document.createElement('div');
        body.className = 'body';
        body.textContent = msg.body;

        bubble.append(meta, body);
        el.append(avatar, bubble);
        return el;
    };

    const renderMessages = () => {
        messagesEl.innerHTML = '';
        if (!messages.length) {
            showEmpty('Room ini masih kosong', 'Kirim pesan pertama untuk memulai percakapan.');
            return;
        }
        messages.forEach(item => messagesEl.appendChild(buildMessage(item)));
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const addMessage = (msg, received = false) => {
        if (messages.some(item => item.data.id === msg.id)) return;
        messages.push({ data: msg, received });
        const empty = messagesEl.querySelector('.empty');
        if (empty) empty.remove();
        messagesEl.appendChild(buildMessage({ data: msg, received }));
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const loadUsers = async () => {
        const { data } = await api('/users');
        userEl.innerHTML = '';
        data.forEach(u => userEl.add(new Option(u.name, u.id)));
        if (!data.length) userEl.add(new Option('— create a user first —', ''));
    };

    const loadRooms = async () => {
        const { data } = await api('/rooms');
        roomEl.innerHTML = '';
        data.forEach(r => roomEl.add(new Option(r.name, r.id)));
        if (!data.length) roomEl.add(new Option('— no rooms yet —', ''));
    };

    const loadMessages = async (roomId) => {
        messages = [];
        messagesEl.innerHTML = '';
        if (!roomId) return;
        const { data } = await api(`/rooms/${roomId}/messages`);
        messages = data.map(msg => ({ data: msg, received: false }));
        renderMessages();
    };

    const subscribe = async (roomId) => {
        if (!roomId) return;
        if (channel) pusher.unsubscribe(channel.name);
        channel = pusher.subscribe('chat.' + roomId);
        channel.bind('MessageSent', (payload) => {
            addMessage(payload.message, true);
        });
        await loadMessages(roomId);
        setStatus('subscribed to room ' + roomId, 'online');
        bodyEl.disabled = false;
        sendBtn.disabled = false;
        bodyEl.focus();
    };

    const connect = async () => {
        const { reverb } = await api('/config');
        pusher = new Pusher(reverb.key, {
            wsHost: reverb.host,
            wsPort: reverb.port,
            wssPort: reverb.port,
            forceTLS: reverb.scheme === 'https',
            enabledTransports: ['ws', 'wss'],
            cluster: 'mt1',
            disableStats: true,
        });
        pusher.connection.bind('connected', () => setStatus('connected', 'online'));
        pusher.connection.bind('disconnected', () => setStatus('disconnected', 'offline'));
    };

    const send = async () => {
        const body = bodyEl.value.trim();
        const roomId = roomEl.value;
        const userId = userEl.value;
        if (!body || !roomId || !userId) return;
        bodyEl.value = '';
        await api('/messages', {
            method: 'POST',
            body: JSON.stringify({ room_id: Number(roomId), user_id: Number(userId), body }),
        });
        // Local echo is also delivered by the broadcast; avoid duplicates by relying on the event.
    };

    subscribeBtn.addEventListener('click', () => subscribe(roomEl.value));
    roomEl.addEventListener('change', () => subscribe(roomEl.value));
    userEl.addEventListener('change', renderMessages);
    sendBtn.addEventListener('click', send);
    bodyEl.addEventListener('keydown', (e) => { if (e.key === 'Enter') send(); });

    (async () => {
        await connect();
        await loadUsers();
        await loadRooms();
    })();
</script>
</body>
</html>
