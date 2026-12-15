// Floating AI Assistant chat widget untuk Open Store (database-driven lokal).
(function () {
    const root = document.getElementById('os-chat-root');
    if (!root) return;

    const toggleBtn = document.getElementById('os-chat-toggle');
    const panel = document.getElementById('os-chat-panel');
    const closeBtn = document.getElementById('os-chat-close');
    const resetBtn = document.getElementById('os-chat-reset');
    const messagesEl = document.getElementById('os-chat-messages');
    const form = document.getElementById('os-chat-form');
    const input = document.getElementById('os-chat-input');
    const sendBtn = document.getElementById('os-chat-send');
    const iconOpen = document.getElementById('os-chat-fab-icon-open');
    const iconClose = document.getElementById('os-chat-fab-icon-close');

    const chatUrl = root.dataset.chatUrl;
    const currentAppSlug = root.dataset.currentApp || '';
    const currentAppName = root.dataset.currentAppName || '';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const STORAGE_KEY = 'open_store_ai_chat_v1';
    const OPEN_STATE_KEY = 'open_store_ai_open_v1';

    let history = [];
    let isLoading = false;

    const make = (tag, cls, text) => {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (text !== undefined && text !== null) el.textContent = text;
        return el;
    };

    // Render teks dengan dukungan aman untuk **bold**, *italic*, dan baris baru (tanpa innerHTML).
    function renderFormattedText(container, text) {
        const lines = String(text || '').split('\n');
        lines.forEach((line, lineIdx) => {
            if (lineIdx > 0) container.append(document.createElement('br'));

            const regex = /(\*\*[^*]+\*\*|\*[^*]+\*)/g;
            let lastIndex = 0;
            let match;

            while ((match = regex.exec(line)) !== null) {
                if (match.index > lastIndex) {
                    container.append(document.createTextNode(line.slice(lastIndex, match.index)));
                }
                const token = match[0];
                if (token.startsWith('**') && token.endsWith('**')) {
                    container.append(make('strong', '', token.slice(2, -2)));
                } else if (token.startsWith('*') && token.endsWith('*')) {
                    container.append(make('em', '', token.slice(1, -1)));
                }
                lastIndex = regex.lastIndex;
            }

            if (lastIndex < line.length) {
                container.append(document.createTextNode(line.slice(lastIndex)));
            }
        });
    }

    function buildAppCard(app) {
        const card = make('a', 'os-chat-app-card');
        card.href = app.url;

        if (app.icon) {
            const img = make('img', 'os-chat-app-icon-img');
            img.src = app.icon;
            img.alt = app.name;
            card.append(img);
        } else {
            const box = make('div', 'os-chat-app-icon tone-' + (app.tone || 'teal'));
            box.append(make('i', 'bi bi-box'));
            card.append(box);
        }

        const body = make('div', 'os-chat-app-body');
        const head = make('div', 'd-flex align-items-center justify-content-between gap-2');
        head.append(make('span', 'os-chat-app-name text-truncate', app.name));
        head.append(make('span', 'os-chat-app-cat', app.category || 'Other'));
        body.append(head);

        if (app.short_description) {
            body.append(make('div', 'os-chat-app-desc', app.short_description));
        }

        const meta = make('div', 'os-chat-app-meta');
        const dl = make('span', '');
        dl.append(make('i', 'bi bi-download me-1'), document.createTextNode(Number(app.downloads || 0).toLocaleString()));
        meta.append(dl);

        if (app.rating && Number(app.rating) > 0) {
            const rt = make('span', '');
            rt.append(make('i', 'bi bi-star-fill text-warning me-1'), document.createTextNode(Number(app.rating).toFixed(1)));
            meta.append(rt);
        }

        const open = make('span', 'ms-auto text-accent fw-semibold');
        open.append(document.createTextNode('Detail '), make('i', 'bi bi-arrow-right'));
        meta.append(open);

        body.append(meta);
        card.append(body);
        return card;
    }

    function renderMessage(item) {
        const row = make('div', 'os-chat-msg ' + (item.role === 'user' ? 'is-user' : 'is-bot'));

        const bubble = make('div', 'os-chat-bubble');
        const textEl = make('div', 'os-chat-text');
        renderFormattedText(textEl, item.text);
        bubble.append(textEl);

        if (Array.isArray(item.apps) && item.apps.length) {
            const list = make('div', 'os-chat-apps');
            item.apps.forEach((app) => list.append(buildAppCard(app)));
            bubble.append(list);
        }

        if (Array.isArray(item.links) && item.links.length) {
            const linkWrap = make('div', 'os-chat-links');
            item.links.forEach((lnk) => {
                const a = make('a', 'btn btn-sm btn-outline-accent rounded-pill os-chat-link-btn', lnk.label);
                a.href = lnk.url;
                if (/^https?:\/\//i.test(lnk.url) && !lnk.url.startsWith(window.location.origin)) {
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                }
                linkWrap.append(a);
            });
            bubble.append(linkWrap);
        }

        if (Array.isArray(item.suggestions) && item.suggestions.length) {
            const chips = make('div', 'os-chat-suggestions');
            item.suggestions.forEach((promptText) => {
                const btn = make('button', 'os-chat-chip', promptText);
                btn.type = 'button';
                btn.addEventListener('click', () => sendMessage(promptText));
                chips.append(btn);
            });
            bubble.append(chips);
        }

        row.append(bubble);
        messagesEl.append(row);
    }

    function scrollToBottom() {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function saveHistory() {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(history.slice(-30)));
        } catch (_) {
            // Abaikan jika sessionStorage penuh atau diblokir.
        }
    }

    function getWelcomeMessage() {
        const baseSuggestions = [
            'Aplikasi paling populer',
            'Daftar semua kategori',
            'Rekomendasi aplikasi desain',
            'Cara download aplikasi',
        ];

        if (currentAppName) {
            return {
                role: 'bot',
                text: `Halo! Saya **Asisten Open Store**.\nKamu sedang melihat halaman **${currentAppName}**. Mau saya ringkaskan detailnya atau carikan aplikasi lain?`,
                apps: [],
                links: [],
                suggestions: [
                    'Ringkas aplikasi ini',
                    'Aplikasi paling populer',
                    'Daftar semua kategori',
                ],
            };
        }

        return {
            role: 'bot',
            text: 'Halo! Saya **Asisten Open Store**.\nTanyakan rekomendasi aplikasi sesuai kebutuhanmu, kategori tersedia, perbandingan aplikasi, atau cara unduh!',
            apps: [],
            links: [],
            suggestions: baseSuggestions,
        };
    }

    function renderAll() {
        messagesEl.replaceChildren();
        history.forEach(renderMessage);
        scrollToBottom();
    }

    function loadHistory() {
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) {
                    history = parsed;
                    renderAll();
                    return;
                }
            }
        } catch (_) {
            // Fallback ke pesan selamat datang.
        }
        history = [getWelcomeMessage()];
        renderAll();
    }

    function showTyping() {
        const row = make('div', 'os-chat-msg is-bot', '');
        row.id = 'os-chat-typing';
        const bubble = make('div', 'os-chat-bubble os-chat-typing');
        bubble.append(make('span'), make('span'), make('span'));
        row.append(bubble);
        messagesEl.append(row);
        scrollToBottom();
    }

    function hideTyping() {
        document.getElementById('os-chat-typing')?.remove();
    }

    async function sendMessage(rawText) {
        const text = String(rawText || '').trim();
        if (!text || isLoading) return;

        isLoading = true;
        input.value = '';
        input.disabled = true;
        sendBtn.disabled = true;

        const userMsg = { role: 'user', text };
        history.push(userMsg);
        renderMessage(userMsg);
        saveHistory();
        showTyping();

        try {
            const res = await fetch(chatUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: text,
                    current_app: currentAppSlug || null,
                }),
            });

            hideTyping();

            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }

            const data = await res.json();
            const botMsg = {
                role: 'bot',
                text: data.reply || 'Maaf, saya belum bisa memproses pertanyaan itu.',
                apps: data.apps || [],
                links: data.links || [],
                suggestions: data.suggestions || [],
            };
            history.push(botMsg);
            renderMessage(botMsg);
            saveHistory();
        } catch (_) {
            hideTyping();
            const errMsg = {
                role: 'bot',
                text: 'Maaf, terjadi gangguan saat menghubungi asisten. Coba kirim ulang sebentar lagi.',
                apps: [],
                links: [],
                suggestions: ['Aplikasi paling populer', 'Daftar semua kategori'],
            };
            history.push(errMsg);
            renderMessage(errMsg);
        } finally {
            isLoading = false;
            input.disabled = false;
            sendBtn.disabled = false;
            input.focus();
            scrollToBottom();
        }
    }

    function setOpen(open) {
        panel.classList.toggle('d-none', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        iconOpen.classList.toggle('d-none', open);
        iconClose.classList.toggle('d-none', !open);
        toggleBtn.classList.toggle('is-open', open);

        try {
            sessionStorage.setItem(OPEN_STATE_KEY, open ? '1' : '0');
        } catch (_) {
            // Abaikan.
        }

        if (open) {
            scrollToBottom();
            setTimeout(() => input.focus(), 60);
        }
    }

    toggleBtn.addEventListener('click', () => {
        const isCurrentlyOpen = !panel.classList.contains('d-none');
        setOpen(!isCurrentlyOpen);
    });

    closeBtn.addEventListener('click', () => setOpen(false));

    resetBtn.addEventListener('click', () => {
        history = [getWelcomeMessage()];
        saveHistory();
        renderAll();
        input.focus();
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        sendMessage(input.value);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.classList.contains('d-none')) {
            setOpen(false);
        }
    });

    loadHistory();

    try {
        if (sessionStorage.getItem(OPEN_STATE_KEY) === '1') {
            setOpen(true);
        }
    } catch (_) {
        // Abaikan.
    }
})();
