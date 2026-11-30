<!-- Unified New Chat Modal (4 Actions: Private Chat, Create Group, Join Room, Scan QR Code) -->
<div id="new-chat-modal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-3 sm:p-4">
    <div class="sl-surface rounded-xl max-w-md w-full p-4 sm:p-5 space-y-4 shadow-xl max-h-[90dvh] overflow-y-auto sl-scroll">
        <div class="flex items-center justify-between pb-2.5 border-b border-[var(--sl-divider)]">
            <div class="flex items-center gap-2">
                <button type="button" id="nc-back-btn" onclick="showNewChatView('menu')" class="hidden min-w-[36px] min-h-[36px] sm:min-w-0 sm:min-h-0 inline-flex items-center justify-center p-1 rounded-lg text-[var(--sl-text-secondary)] hover:bg-[var(--sl-hover)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <h3 id="nc-modal-title" class="text-sm font-bold text-[var(--sl-text-primary)]">New Chat</h3>
            </div>
            <button type="button" onclick="closeNewChatModal()" class="min-w-[36px] min-h-[36px] sm:min-w-0 sm:min-h-0 inline-flex items-center justify-center rounded-lg text-[var(--sl-text-secondary)] hover:text-[var(--sl-text-primary)] text-lg font-bold leading-none">&times;</button>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-lg bg-[var(--sl-accent-coral)]/10 border border-[var(--sl-accent-coral)]/30 text-[var(--sl-accent-coral)] text-xs font-medium space-y-1">
                <div class="font-bold flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Terjadi Kesalahan</span>
                </div>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <!-- View 0: 4-Option Menu -->
        <div id="nc-view-menu" class="space-y-2">
            <button type="button" onclick="showNewChatView('private')" class="w-full p-3 rounded-lg border border-[var(--sl-divider)] hover:bg-[var(--sl-hover)] flex items-center gap-3 text-left transition">
                <div class="w-9 h-9 rounded-lg bg-[var(--sl-soft-teal)] text-[var(--sl-primary-teal)] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <div class="text-xs font-bold text-[var(--sl-text-primary)]">Private Chat</div>
                    <div class="text-[11px] text-[var(--sl-text-secondary)]">Mulai percakapan pribadi 1 lawan 1 terenkripsi</div>
                </div>
            </button>

            <button type="button" onclick="showNewChatView('group')" class="w-full p-3 rounded-lg border border-[var(--sl-divider)] hover:bg-[var(--sl-hover)] flex items-center gap-3 text-left transition">
                <div class="w-9 h-9 rounded-lg bg-[var(--sl-soft-teal)] text-[var(--sl-primary-teal)] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <div class="text-xs font-bold text-[var(--sl-text-primary)]">Create Group</div>
                    <div class="text-[11px] text-[var(--sl-text-secondary)]">Buat room grup P2P Mesh dengan multi-anggota</div>
                </div>
            </button>

            <button type="button" onclick="showNewChatView('join')" class="w-full p-3 rounded-lg border border-[var(--sl-divider)] hover:bg-[var(--sl-hover)] flex items-center gap-3 text-left transition">
                <div class="w-9 h-9 rounded-lg bg-[var(--sl-soft-teal)] text-[var(--sl-primary-teal)] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                </div>
                <div>
                    <div class="text-xs font-bold text-[var(--sl-text-primary)]">Join Room</div>
                    <div class="text-[11px] text-[var(--sl-text-secondary)]">Gabung menggunakan Room ID atau tautan undangan</div>
                </div>
            </button>

            <button type="button" onclick="showNewChatView('qr')" class="w-full p-3 rounded-lg border border-[var(--sl-divider)] hover:bg-[var(--sl-hover)] flex items-center gap-3 text-left transition">
                <div class="w-9 h-9 rounded-lg bg-[var(--sl-accent-coral)]/15 text-[var(--sl-accent-coral)] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3z"/><path d="M17 17h4v4h-4z"/></svg>
                </div>
                <div>
                    <div class="text-xs font-bold text-[var(--sl-text-primary)]">Scan QR Code</div>
                    <div class="text-[11px] text-[var(--sl-text-secondary)]">Pindai QR undangan via kamera atau tempel link</div>
                </div>
            </button>
        </div>

        <!-- View 1: Private Chat Form -->
        <form id="nc-view-private" action="{{ route('rooms.store.web') }}" method="POST" class="hidden space-y-3.5">
            @csrf
            <input type="hidden" name="max_participants" value="2">
            <input type="hidden" name="e2ee_enabled" value="1">
            <div>
                <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">Nama Kontak / Percakapan</label>
                <input type="text" name="room_name" required maxlength="100" placeholder="Contoh: Chat dengan Raka" class="w-full px-3 py-2 rounded-lg sl-input text-base sm:text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">PIN Akses (Opsional)</label>
                <div class="relative">
                    <input type="password" id="nc-private-pin" name="pin" minlength="4" maxlength="16" placeholder="Opsional (minimal 4 karakter jika diisi)" class="w-full px-3 py-2 pr-10 rounded-lg sl-input text-base sm:text-xs">
                    <button type="button" onclick="togglePasswordVisibility('nc-private-pin', this)"
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-md text-[var(--sl-text-secondary)] hover:text-[var(--sl-text-primary)] transition"
                        title="Tampilkan / Sembunyikan PIN">
                        <svg class="w-4 h-4 eye-show" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        <svg class="w-4 h-4 eye-hide hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" /></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="w-full min-h-[42px] sm:min-h-0 py-2.5 rounded-lg sl-btn-coral text-xs font-semibold">Mulai Private Chat</button>
        </form>

        <!-- View 2: Create Group Form -->
        <form id="nc-view-group" action="{{ route('rooms.store.web') }}" method="POST" class="hidden space-y-3.5">
            @csrf
            <input type="hidden" name="e2ee_enabled" value="1">
            <div>
                <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">Nama Grup</label>
                <input type="text" name="room_name" required maxlength="100" placeholder="Contoh: Tim Keamanan Jaringan" class="w-full px-3 py-2 rounded-lg sl-input text-base sm:text-xs">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">Maks. Anggota</label>
                    <input type="number" name="max_participants" min="3" max="50" value="10" class="w-full px-3 py-2 rounded-lg sl-input text-base sm:text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">PIN (Opsional)</label>
                    <div class="relative">
                        <input type="password" id="nc-group-pin" name="pin" minlength="4" maxlength="16" placeholder="Opsional (min. 4 kar.)" class="w-full px-3 py-2 pr-10 rounded-lg sl-input text-base sm:text-xs">
                        <button type="button" onclick="togglePasswordVisibility('nc-group-pin', this)"
                            class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-md text-[var(--sl-text-secondary)] hover:text-[var(--sl-text-primary)] transition"
                            title="Tampilkan / Sembunyikan PIN">
                            <svg class="w-4 h-4 eye-show" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg class="w-4 h-4 eye-hide hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" /></svg>
                        </button>
                    </div>
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs text-[var(--sl-text-secondary)] cursor-pointer">
                <input type="checkbox" name="dynamic_pin_enabled" value="1" class="rounded">
                <span>Aktifkan Dynamic PIN (TOTP 30 detik)</span>
            </label>
            <button type="submit" class="w-full min-h-[42px] sm:min-h-0 py-2.5 rounded-lg sl-btn-coral text-xs font-semibold">Buat Group Chat</button>
        </form>

        <!-- View 3: Join Room Form -->
        <form id="nc-view-join" action="{{ route('rooms.join.submit') }}" method="POST" class="hidden space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">Room ID</label>
                <input type="text" name="room_id" required placeholder="Contoh: SEC-8F2-9K1" class="w-full px-3 py-2 rounded-lg sl-input text-base sm:text-xs font-mono uppercase">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[var(--sl-text-primary)] mb-1">PIN Room (Jika Ada)</label>
                <div class="relative">
                    <input type="password" id="nc-join-pin" name="pin" maxlength="16" placeholder="PIN statis atau Dynamic PIN" class="w-full px-3 py-2 pr-10 rounded-lg sl-input text-base sm:text-xs">
                    <button type="button" onclick="togglePasswordVisibility('nc-join-pin', this)"
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-md text-[var(--sl-text-secondary)] hover:text-[var(--sl-text-primary)] transition"
                        title="Tampilkan / Sembunyikan PIN">
                        <svg class="w-4 h-4 eye-show" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        <svg class="w-4 h-4 eye-hide hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" /></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="w-full min-h-[42px] sm:min-h-0 py-2.5 rounded-lg sl-btn-primary text-xs font-semibold">Gabung Room</button>
        </form>

        <!-- View 4: Scan QR Code -->
        <div id="nc-view-qr" class="hidden space-y-3">
            <div class="p-3 rounded-lg bg-[var(--sl-chat-bg)] border border-[var(--sl-divider)] flex flex-col items-center space-y-2.5">
                <div class="w-full max-w-[210px] aspect-square rounded-lg bg-[#182425] overflow-hidden relative flex items-center justify-center">
                    <video id="nc-qr-video" class="w-full h-full object-cover hidden" playsinline></video>
                    <canvas id="nc-qr-canvas" class="hidden"></canvas>
                    <div id="nc-qr-placeholder" class="text-center p-3 text-xs text-[#A5B6B7]">
                        Klik Aktifkan Kamera untuk memindai QR Code
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 w-full">
                    <button type="button" id="nc-btn-start-scan" onclick="ncStartQrScan()" class="flex-1 min-h-[40px] sm:min-h-0 py-1.5 px-2.5 rounded-lg sl-btn-primary text-xs font-semibold">Aktifkan Kamera</button>
                    <button type="button" id="nc-btn-stop-scan" onclick="ncStopQrScan()" class="hidden flex-1 min-h-[40px] sm:min-h-0 py-1.5 px-2.5 rounded-lg sl-btn-secondary text-xs font-semibold">Tutup Kamera</button>
                    <label class="min-h-[40px] sm:min-h-0 inline-flex items-center justify-center py-1.5 px-3 rounded-lg sl-btn-secondary text-xs font-semibold cursor-pointer">
                        Unggah QR
                        <input type="file" accept="image/*" class="hidden" onchange="ncHandleQrFile(this)">
                    </label>
                </div>
            </div>

            <div id="nc-qr-feedback" class="hidden p-2.5 rounded-lg text-xs font-medium"></div>

            <div class="flex gap-2">
                <input type="text" id="nc-qr-manual" placeholder="Atau tempel link undangan..." class="flex-1 min-w-0 px-3 py-2 sm:py-1.5 rounded-lg sl-input text-base sm:text-xs font-mono">
                <button type="button" onclick="ncValidateManual()" class="min-h-[40px] sm:min-h-0 px-3.5 py-1.5 rounded-lg sl-btn-secondary text-xs font-semibold shrink-0">Cek</button>
            </div>

            <div id="nc-qr-confirm" class="hidden p-3 rounded-lg bg-[var(--sl-soft-teal)] border border-[var(--sl-divider)] space-y-2">
                <div id="nc-qr-room-name" class="text-xs font-bold text-[var(--sl-text-primary)]"></div>
                <div id="nc-qr-room-meta" class="text-[11px] text-[var(--sl-text-secondary)]"></div>
                <form action="{{ route('rooms.join.submit') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" id="nc-confirm-room-id" name="room_id">
                    <input type="hidden" id="nc-confirm-token" name="invite_token">
                    <div id="nc-confirm-pin-container" class="hidden relative">
                        <input type="password" id="nc-confirm-pin" name="pin" placeholder="Masukkan PIN room" class="w-full px-2.5 py-2 sm:py-1.5 pr-10 rounded sl-input text-base sm:text-xs">
                        <button type="button" onclick="togglePasswordVisibility('nc-confirm-pin', this)"
                            class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-md text-[var(--sl-text-secondary)] hover:text-[var(--sl-text-primary)] transition"
                            title="Tampilkan / Sembunyikan PIN">
                            <svg class="w-4 h-4 eye-show" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg class="w-4 h-4 eye-hide hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" /></svg>
                        </button>
                    </div>
                    <button type="submit" class="w-full min-h-[40px] sm:min-h-0 py-2 rounded-lg sl-btn-coral text-xs font-semibold">Konfirmasi &amp; Gabung</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openNewChatModal(view = 'menu') {
        document.getElementById('new-chat-modal')?.classList.remove('hidden');
        showNewChatView(view);
    }
    window.openNewChatModal = openNewChatModal;

    function closeNewChatModal() {
        ncStopQrScan();
        document.getElementById('new-chat-modal')?.classList.add('hidden');
    }
    window.closeNewChatModal = closeNewChatModal;

    function showNewChatView(view) {
        ncStopQrScan();
        const views = ['menu', 'private', 'group', 'join', 'qr'];
        views.forEach(v => document.getElementById('nc-view-' + v)?.classList.add('hidden'));
        document.getElementById('nc-view-' + view)?.classList.remove('hidden');

        const backBtn = document.getElementById('nc-back-btn');
        const titleEl = document.getElementById('nc-modal-title');
        const titles = {
            menu: 'New Chat',
            private: 'New Private Chat',
            group: 'Create Group',
            join: 'Join Room',
            qr: 'Scan QR Code',
        };
        if (titleEl) titleEl.textContent = titles[view] || 'New Chat';
        if (backBtn) backBtn.classList.toggle('hidden', view === 'menu');
    }

    function ncStartQrScan() {
        const video = document.getElementById('nc-qr-video');
        const canvas = document.getElementById('nc-qr-canvas');
        const placeholder = document.getElementById('nc-qr-placeholder');
        document.getElementById('nc-qr-feedback').classList.add('hidden');
        document.getElementById('nc-qr-confirm').classList.add('hidden');

        video.classList.remove('hidden');
        placeholder.classList.add('hidden');
        document.getElementById('nc-btn-start-scan').classList.add('hidden');
        document.getElementById('nc-btn-stop-scan').classList.remove('hidden');

        window.startQrScanner?.({
            videoEl: video,
            canvasEl: canvas,
            onDetected: (raw) => { ncStopQrScan(); ncValidatePayload(raw); },
            onError: (_c, msg) => { ncStopQrScan(); ncShowFeedback('error', msg); },
        });
    }

    function ncStopQrScan() {
        window.stopQrScanner?.();
        document.getElementById('nc-qr-video')?.classList.add('hidden');
        document.getElementById('nc-qr-placeholder')?.classList.remove('hidden');
        document.getElementById('nc-btn-start-scan')?.classList.remove('hidden');
        document.getElementById('nc-btn-stop-scan')?.classList.add('hidden');
    }

    async function ncHandleQrFile(input) {
        const file = input.files?.[0];
        if (!file) return;
        try {
            const raw = await window.scanQrFromFile(file);
            await ncValidatePayload(raw);
        } catch (err) {
            ncShowFeedback('error', err.message || 'QR Code tidak terbaca.');
        } finally {
            input.value = '';
        }
    }

    function ncValidateManual() {
        const val = document.getElementById('nc-qr-manual').value.trim();
        if (!val) return ncShowFeedback('error', 'Masukkan tautan undangan atau Room ID.');
        ncValidatePayload(val);
    }

    function ncShowFeedback(type, msg) {
        const el = document.getElementById('nc-qr-feedback');
        el.className = 'p-2.5 rounded-lg text-xs font-medium ' + (type === 'error'
            ? 'bg-[var(--sl-accent-coral)]/15 text-[var(--sl-accent-coral)]'
            : 'bg-[var(--sl-soft-teal)] text-[var(--sl-primary-teal)]');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    async function ncValidatePayload(raw) {
        const parsed = window.parseInvitationInput?.(raw);
        if (!parsed || !parsed.roomId) {
            return ncShowFeedback('error', 'Format QR Code atau tautan tidak valid.');
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        try {
            const res = await fetch('/api/rooms/validate-invite', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ room_id: parsed.roomId, invite_token: parsed.inviteToken || '' }),
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                document.getElementById('nc-qr-confirm').classList.add('hidden');
                return ncShowFeedback('error', data.message || 'Undangan tidak valid.');
            }
            const r = data.room;
            document.getElementById('nc-qr-feedback').classList.add('hidden');
            document.getElementById('nc-qr-room-name').textContent = r.room_name;
            document.getElementById('nc-qr-room-meta').textContent = `${r.room_id} • ${r.is_group ? 'Group' : 'Private'} • ${r.active_participants_count}/${r.max_participants} anggota`;
            document.getElementById('nc-confirm-room-id').value = r.room_id;
            document.getElementById('nc-confirm-token').value = parsed.inviteToken || '';
            const pinWrap = document.getElementById('nc-confirm-pin-container');
            const pinInput = document.getElementById('nc-confirm-pin');
            if (pinWrap) pinWrap.classList.toggle('hidden', !r.requires_pin);
            if (pinInput && !r.requires_pin) pinInput.value = '';
            document.getElementById('nc-qr-confirm').classList.remove('hidden');
        } catch (e) {
            ncShowFeedback('error', 'Gagal memvalidasi undangan.');
        }
    }

    @if($errors->any() || session('error'))
        document.addEventListener('DOMContentLoaded', () => {
            const v = '{{ old("room_id") ? "join" : (old("max_participants") == 2 ? "private" : (old("room_name") ? "group" : "menu")) }}';
            openNewChatModal(v);
        });
    @endif
</script>
