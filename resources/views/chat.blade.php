<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Live Chat Demo</title>
    <style>
        :root { color-scheme: dark; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            padding: 14px 20px;
            background: #1e293b;
            border-bottom: 1px solid #334155;
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }
        header h1 { font-size: 16px; margin: 0 12px 0 0; letter-spacing: .5px; }
        label { font-size: 12px; color: #94a3b8; display: flex; flex-direction: column; gap: 4px; }
        select, input, button {
            background: #0b1220;
            color: #e2e8f0;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 13px;
        }
        button { cursor: pointer; background: #2563eb; border-color: #2563eb; font-weight: 600; }
        button:hover { background: #1d4ed8; }
        button.ghost { background: transparent; border-color: #334155; font-weight: 500; }
        #status { font-size: 12px; padding: 4px 10px; border-radius: 999px; background: #334155; }
        #status.online { background: #166534; }
        #status.offline { background: #7f1d1d; }
        main { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 10px; }
        .msg { max-width: 70%; padding: 10px 14px; border-radius: 12px; background: #1e293b; align-self: flex-start; }
        .msg .meta { font-size: 11px; color: #94a3b8; margin-bottom: 3px; }
        .msg.received { border-left: 3px solid #22c55e; }
        footer { padding: 14px 20px; background: #1e293b; border-top: 1px solid #334155; display: flex; gap: 10px; }
        footer input { flex: 1; }
        .hint { font-size: 12px; color: #64748b; padding: 0 20px 10px; }
    </style>
</head>
<body>
<header>
    <h1>Live Chat</h1>
    <label>User
        <select id="user"></select>
    </label>
    <label>Room
        <select id="room"></select>
    </label>
    <button class="ghost" id="subscribe">Subscribe room</button>
    <span id="status">disconnected</span>
</header>

<main id="messages"></main>
<div class="hint">Open this page in two browser tabs, subscribe to the same room, and send a message — both tabs receive the broadcast instantly.</div>

<footer>
    <input id="body" placeholder="Type a message and press Enter..." autocomplete="off" disabled>
    <button id="send" disabled>Send</button>
</footer>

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

    const addMessage = (msg, received = false) => {
        const el = document.createElement('div');
        el.className = 'msg' + (received ? ' received' : '');
        const name = msg.user?.name ?? 'User ' + msg.user_id;
        const time = msg.created_at ? new Date(msg.created_at).toLocaleTimeString() : '';
        el.innerHTML = `<div class="meta">${name} · ${time}</div><div></div>`;
        el.querySelector('div:last-child').textContent = msg.body;
        messagesEl.appendChild(el);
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
        messagesEl.innerHTML = '';
        if (!roomId) return;
        const { data } = await api(`/rooms/${roomId}/messages`);
        data.forEach(m => addMessage(m));
    };

    const subscribe = async (roomId) => {
        if (!roomId) return;
        if (channel) pusher.unsubscribe(channel.name);
        channel = pusher.subscribe('chat.' + roomId);
        channel.bind('MessageSent', (payload) => {
            addMessage(payload.message, true);
        });
        await loadMessages(roomId);
        statusEl.textContent = 'subscribed to room ' + roomId;
        statusEl.className = 'online';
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
        pusher.connection.bind('connected', () => {
            statusEl.textContent = 'connected';
            statusEl.className = 'online';
        });
        pusher.connection.bind('disconnected', () => {
            statusEl.textContent = 'disconnected';
            statusEl.className = 'offline';
        });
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
