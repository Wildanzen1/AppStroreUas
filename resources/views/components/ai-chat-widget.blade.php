@php
    $currentApp = request()->routeIs('applications.show') ? request()->route('application') : null;
    $currentAppSlug = $currentApp instanceof \App\Models\Application ? $currentApp->slug : '';
    $currentAppName = $currentApp instanceof \App\Models\Application ? $currentApp->name : '';
@endphp

<div class="os-chat-root" id="os-chat-root"
     data-chat-url="{{ route('assistant.chat') }}"
     data-current-app="{{ $currentAppSlug }}"
     data-current-app-name="{{ $currentAppName }}">

    <button type="button"
            class="os-chat-fab"
            id="os-chat-toggle"
            aria-expanded="false"
            aria-controls="os-chat-panel"
            aria-label="Buka Asisten AI Open Store">
        <span class="os-chat-fab-icon" aria-hidden="true">
            <i class="bi bi-stars" id="os-chat-fab-icon-open"></i>
            <i class="bi bi-x-lg d-none" id="os-chat-fab-icon-close"></i>
        </span>
        <span class="os-chat-fab-label">AI Asisten</span>
    </button>

    <section class="os-chat-panel d-none"
             id="os-chat-panel"
             role="dialog"
             aria-label="Open Store AI Assistant">

        <header class="os-chat-header">
            <div class="d-flex align-items-center gap-2">
                <div class="os-chat-avatar" aria-hidden="true">
                    <i class="bi bi-stars"></i>
                </div>
                <div>
                    <h2 class="os-chat-title mb-0">Open Store AI</h2>
                    <div class="os-chat-status">
                        <span class="os-chat-dot"></span>
                        <span>Asisten Katalog • Online</span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button" class="os-chat-icon-btn" id="os-chat-reset" title="Mulai ulang chat" aria-label="Mulai ulang chat">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
                <button type="button" class="os-chat-icon-btn" id="os-chat-close" title="Tutup" aria-label="Tutup chat">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </header>

        <div class="os-chat-messages" id="os-chat-messages" aria-live="polite"></div>

        <form class="os-chat-form" id="os-chat-form" autocomplete="off">
            <input type="text"
                   class="form-control os-chat-input"
                   id="os-chat-input"
                   name="message"
                   maxlength="500"
                   placeholder="Tanya rekomendasi aplikasi, kategori, cara unduh..."
                   aria-label="Tulis pesan untuk AI Asisten">
            <button type="submit" class="btn btn-accent os-chat-send" id="os-chat-send" aria-label="Kirim pesan">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>
    </section>
</div>
