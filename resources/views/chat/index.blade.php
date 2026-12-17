<x-app-layout>
    @push('styles')
    <style>
        .st-chat-shell {
            height: calc(100dvh - 116px);
            min-height: 460px;
        }
        .st-chat-bubble {
            max-width: 72%;
            border-radius: 14px;
        }
        .st-chat-bubble-in {
            background: var(--st-surface);
            color: var(--st-text);
            border: 1px solid var(--st-border);
        }
        .user-chat-item.active {
            background-color: var(--st-primary-soft) !important;
            color: var(--st-primary) !important;
            border-color: var(--st-border) !important;
        }
        .user-chat-item.active small {
            color: var(--st-primary) !important;
            opacity: 0.85;
        }
        @media (max-width: 767.98px) {
            .st-chat-shell {
                height: calc(100dvh - 96px);
                min-height: 420px;
            }
            .st-chat-bubble {
                max-width: 86%;
            }
            .st-chat-shell:not(.is-thread-open) #stChatMainPane {
                display: none !important;
            }
            .st-chat-shell.is-thread-open #stChatSidebarPane {
                display: none !important;
            }
        }
    </style>
    @endpush

    <div class="container-fluid px-2 px-sm-3 px-lg-4">
        <div class="card overflow-hidden mb-0 st-chat-shell" id="stChatShell">
            <div class="row g-0 h-100">
                <!-- Colleagues List -->
                <div class="col-12 col-md-4 col-lg-3 border-end d-flex flex-column h-100" id="stChatSidebarPane" style="background: var(--st-surface);">
                    <div class="p-2 p-sm-3 border-bottom flex-shrink-0">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 fw-bold fs-6">Direct Messages</h5>
                            <div class="d-flex gap-1">
                                <button type="button" id="stChatSoundBtn" class="btn btn-sm btn-outline-secondary" title="Toggle message notification sound" aria-label="Toggle notification sound">
                                    <i class="fi fi-rr-volume" id="stChatSoundIcon"></i>
                                </button>
                                <a href="{{ route('chat.channels.index') }}" class="btn btn-sm btn-outline-secondary" title="Group Channels">
                                    <i class="fi fi-rr-comments"></i>
                                </a>
                                <a href="{{ route('chat.search') }}" class="btn btn-sm btn-outline-secondary" title="Search messages" aria-label="Search messages">
                                    <i class="fi fi-rr-search"></i>
                                </a>
                            </div>
                        </div>
                        <input type="search" id="people-filter" class="form-control form-control-sm" placeholder="Find a colleague…" aria-label="Find a person">
                    </div>

                    <div class="list-group list-group-flush overflow-auto flex-grow-1" id="stChatUserList">
                        @foreach($users as $user)
                            @php $unread = $unreadByUser[$user->id] ?? 0; @endphp
                            <a href="#"
                               class="list-group-item list-group-item-action user-chat-item py-2 px-3"
                               data-id="{{ $user->id }}"
                               data-role="{{ $user->designation ?: ucfirst($user->role) }}">
                                <div class="d-flex align-items-center gap-2">
                                    @if($user->avatar_url)
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover flex-shrink-0" width="34" height="34">
                                    @else
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:34px;height:34px;font-size:.76rem;">
                                            {{ $user->avatar_initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-grow-1">
                                        <h6 class="mb-0 small fw-semibold text-truncate">{{ $user->name }}</h6>
                                        <small class="text-muted text-truncate d-block" style="font-size:.72rem;">{{ $user->designation ?: ucfirst($user->role) }}</small>
                                    </div>
                                    <span class="badge bg-success rounded-pill tabular-nums js-user-unread {{ $unread > 0 ? '' : 'd-none' }}">{{ $unread }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Active Conversation Area -->
                <div class="col-12 col-md-8 col-lg-9 d-flex flex-column h-100" id="stChatMainPane">
                    <div class="px-3 py-2 border-bottom d-none align-items-center gap-2 flex-shrink-0" id="chat-header" style="background: var(--st-surface); min-height: 54px;">
                        <button type="button" class="btn btn-sm btn-outline-secondary d-md-none flex-shrink-0" id="stChatBackBtn" aria-label="Back to conversations">
                            <i class="fi fi-rr-arrow-left"></i>
                        </button>
                        <div class="min-w-0 flex-grow-1">
                            <h6 class="mb-0 fw-bold text-truncate" id="chat-user-name">Select a colleague</h6>
                            <small class="text-muted text-truncate d-block" id="chat-user-sub" style="font-size:.72rem;"></small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary flex-shrink-0" id="chat-settings-btn" title="Chat settings" aria-label="Chat settings">
                            <i class="fi fi-rr-settings"></i>
                        </button>
                    </div>

                    <div class="flex-grow-1 p-2 p-sm-3 overflow-auto" id="chat-messages" style="background: var(--st-surface-subtle);">
                        <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted text-center px-3">
                            <i class="fi fi-rr-comment-alt fs-1 opacity-25 mb-2"></i>
                            <div class="fw-medium">Select a colleague to start chatting</div>
                            <small class="mt-1 opacity-75">Incoming messages chime and appear live</small>
                        </div>
                    </div>

                    <div class="p-2 p-sm-3 border-top d-none flex-shrink-0" id="chat-input-area" style="background: var(--st-surface);">
                        <form id="chat-form" class="d-flex gap-2 align-items-center" enctype="multipart/form-data">
                            <input type="hidden" id="chat-to-id">

                            <label for="attachment-input" class="btn btn-outline-secondary btn-sm mb-0 flex-shrink-0" style="cursor: pointer;" title="Attach file">
                                <i class="fi fi-rr-clip"></i>
                            </label>
                            <input type="file" id="attachment-input" class="d-none" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.txt,.csv,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip">

                            <button type="button" class="btn btn-outline-secondary btn-sm flex-shrink-0" id="emoji-btn" title="Emoji">
                                <i class="fi fi-rr-smile"></i>
                            </button>

                            <input type="text" class="form-control form-control-sm" id="message-input" placeholder="Type a message…" autocomplete="off">

                            <button type="submit" class="btn btn-primary btn-sm flex-shrink-0 px-3" aria-label="Send message">
                                <i class="fi fi-rr-paper-plane"></i>
                            </button>
                        </form>
                        <div id="file-preview" class="mt-2 d-none">
                            <span class="badge bg-secondary-subtle text-secondary border">
                                <span id="file-name"></span>
                                <button type="button" class="btn-close ms-2" style="font-size: 0.5rem;" id="remove-file"></button>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Modal -->
    <div class="modal fade" id="chatSettingsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chat Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Background Color</label>
                        <input type="color" class="form-control form-control-color" id="chat-bg-color" value="#f8fafc">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Background Image URL (Optional)</label>
                        <input type="text" class="form-control" id="chat-bg-image" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="chat-sound-switch" checked>
                        <label class="form-check-label" for="chat-sound-switch">Play notification chime on incoming messages</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="test-chat-sound">Test Sound</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary btn-sm" id="save-chat-settings">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script type="module">
        import { createPopup } from 'https://unpkg.com/@picmo/popup-picker@latest/dist/index.js?module';

        document.addEventListener('DOMContentLoaded', function () {
            const shell = document.getElementById('stChatShell');
            const userItems = document.querySelectorAll('.user-chat-item');
            const chatHeader = document.getElementById('chat-header');
            const chatUserName = document.getElementById('chat-user-name');
            const chatUserSub = document.getElementById('chat-user-sub');
            const chatMessages = document.getElementById('chat-messages');
            const chatInputArea = document.getElementById('chat-input-area');
            const chatForm = document.getElementById('chat-form');
            const chatToId = document.getElementById('chat-to-id');
            const messageInput = document.getElementById('message-input');
            const attachmentInput = document.getElementById('attachment-input');
            const filePreview = document.getElementById('file-preview');
            const fileNameSpan = document.getElementById('file-name');
            const removeFileBtn = document.getElementById('remove-file');
            const emojiBtn = document.getElementById('emoji-btn');
            const backBtn = document.getElementById('stChatBackBtn');
            const soundBtn = document.getElementById('stChatSoundBtn');
            const soundIcon = document.getElementById('stChatSoundIcon');
            const soundSwitch = document.getElementById('chat-sound-switch');
            const authUserId = {{ Auth::id() }};

            let currentUserId = null;
            let lastMessageId = 0;
            let threadPollInFlight = false;

            // Sound toggle sync
            function refreshSoundUi() {
                const enabled = window.StaffeeChatNotify ? window.StaffeeChatNotify.isSoundEnabled() : true;
                if (soundIcon) {
                    soundIcon.className = enabled ? 'fi fi-rr-volume' : 'fi fi-rr-volume-mute text-danger';
                }
                if (soundBtn) {
                    soundBtn.title = enabled ? 'Notification sound ON (click to mute)' : 'Notification sound MUTED (click to unmute)';
                }
                if (soundSwitch) {
                    soundSwitch.checked = enabled;
                }
            }
            refreshSoundUi();

            soundBtn?.addEventListener('click', () => {
                if (!window.StaffeeChatNotify) return;
                const next = !window.StaffeeChatNotify.isSoundEnabled();
                window.StaffeeChatNotify.setSoundEnabled(next);
                refreshSoundUi();
                if (next) {
                    window.StaffeeChatNotify.playSound(true);
                }
            });

            document.getElementById('test-chat-sound')?.addEventListener('click', () => {
                window.StaffeeChatNotify?.unlockAudio();
                window.StaffeeChatNotify?.playSound(true);
            });

            // Emoji Picker (gracefully handle offline/CDN failure)
            let picker = null;
            try {
                picker = createPopup({}, {
                    referenceElement: emojiBtn,
                    triggerElement: emojiBtn,
                    position: 'top-start'
                });
                emojiBtn?.addEventListener('click', () => picker.toggle());
                picker.addEventListener('emoji:select', (selection) => {
                    messageInput.value += selection.emoji;
                    messageInput.focus();
                });
            } catch {}

            // Saved chat appearance settings
            const savedBgColor = localStorage.getItem('chatBgColor');
            const savedBgImage = localStorage.getItem('chatBgImage');
            if (savedBgColor) {
                chatMessages.style.backgroundColor = savedBgColor;
                const colorInput = document.getElementById('chat-bg-color');
                if (colorInput) colorInput.value = savedBgColor;
            }
            if (savedBgImage) {
                chatMessages.style.backgroundImage = `url(${savedBgImage})`;
                chatMessages.style.backgroundSize = 'cover';
                const imgInput = document.getElementById('chat-bg-image');
                if (imgInput) imgInput.value = savedBgImage;
            }

            document.getElementById('chat-settings-btn')?.addEventListener('click', () => {
                refreshSoundUi();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('chatSettingsModal')).show();
            });

            document.getElementById('save-chat-settings')?.addEventListener('click', () => {
                const color = document.getElementById('chat-bg-color').value;
                const image = document.getElementById('chat-bg-image').value.trim();

                localStorage.setItem('chatBgColor', color);
                localStorage.setItem('chatBgImage', image);
                if (window.StaffeeChatNotify && soundSwitch) {
                    window.StaffeeChatNotify.setSoundEnabled(soundSwitch.checked);
                    refreshSoundUi();
                }

                chatMessages.style.backgroundColor = color;
                if (image) {
                    chatMessages.style.backgroundImage = `url(${image})`;
                    chatMessages.style.backgroundSize = 'cover';
                } else {
                    chatMessages.style.backgroundImage = 'none';
                }

                bootstrap.Modal.getInstance(document.getElementById('chatSettingsModal'))?.hide();
            });

            // File Attachment Preview
            attachmentInput?.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    filePreview.classList.remove('d-none');
                    fileNameSpan.textContent = this.files[0].name;
                }
            });

            removeFileBtn?.addEventListener('click', function () {
                attachmentInput.value = '';
                filePreview.classList.add('d-none');
            });

            // Mobile back button
            backBtn?.addEventListener('click', () => {
                shell.classList.remove('is-thread-open');
                window.StaffeeActiveChatUserId = null;
            });

            // Select colleague
            userItems.forEach(item => {
                item.addEventListener('click', function (e) {
                    e.preventDefault();
                    window.StaffeeChatNotify?.unlockAudio();

                    userItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');

                    const userId = this.getAttribute('data-id');
                    const userName = this.querySelector('h6').innerText;
                    const userRole = this.getAttribute('data-role') || '';

                    currentUserId = userId;
                    lastMessageId = 0;
                    window.StaffeeActiveChatUserId = userId;
                    chatToId.value = userId;
                    chatUserName.innerText = userName;
                    chatUserSub.innerText = userRole;

                    const badge = this.querySelector('.js-user-unread');
                    if (badge) {
                        badge.textContent = '0';
                        badge.classList.add('d-none');
                    }

                    chatHeader.classList.remove('d-none');
                    chatHeader.classList.add('d-flex');
                    chatInputArea.classList.remove('d-none');
                    shell.classList.add('is-thread-open');

                    loadMessages(userId);
                    messageInput.focus();
                });
            });

            // Send message
            chatForm.addEventListener('submit', function (e) {
                e.preventDefault();
                window.StaffeeChatNotify?.unlockAudio();
                const message = messageInput.value;
                const file = attachmentInput.files[0];

                if (!currentUserId || (!message && !file)) return;

                const formData = new FormData();
                formData.append('to_id', currentUserId);
                if (message) formData.append('body', message);
                if (file) formData.append('attachment', file);

                fetch('{{ route("chat.send") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json().then(data => ({ ok: response.ok, data })))
                .then(({ ok, data }) => {
                    if (!ok || data.error) {
                        const first = data.errors ? Object.values(data.errors)[0][0] : null;
                        alert(first || data.error || data.message || 'The message could not be sent.');
                        return;
                    }
                    appendMessage(data, true);
                    messageInput.value = '';
                    attachmentInput.value = '';
                    filePreview.classList.add('d-none');
                    scrollToBottom();
                });
            });

            function loadMessages(userId) {
                chatMessages.innerHTML = '<div class="text-center text-muted small p-3">Loading messages…</div>';

                fetch(`{{ url('chat/messages') }}/${userId}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(response => response.json())
                    .then(messages => {
                        chatMessages.innerHTML = '';
                        if (messages.length === 0) {
                            chatMessages.innerHTML = '<div class="text-center text-muted small p-4 js-empty-thread">No messages yet. Say hello!</div>';
                        } else {
                            messages.forEach(msg => {
                                const isMe = Number(msg.from_id) === Number(authUserId);
                                appendMessage(msg, isMe);
                            });
                        }
                        scrollToBottom();
                        window.StaffeeChatNotify?.pollUnread();
                    });
            }

            function pollActiveThread() {
                if (!currentUserId || threadPollInFlight || document.hidden) return;
                threadPollInFlight = true;

                fetch(`{{ url('chat/messages') }}/${currentUserId}?after=${lastMessageId}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(r => (r.ok ? r.json() : []))
                    .then(newMsgs => {
                        if (!Array.isArray(newMsgs) || newMsgs.length === 0) return;

                        let receivedIncoming = false;
                        newMsgs.forEach(msg => {
                            const isMe = Number(msg.from_id) === Number(authUserId);
                            const added = appendMessage(msg, isMe);
                            if (added && !isMe) {
                                receivedIncoming = true;
                            }
                        });

                        if (receivedIncoming) {
                            window.StaffeeChatNotify?.playSound(false);
                            window.StaffeeChatNotify?.pollUnread();
                        }
                        scrollToBottom();
                    })
                    .catch(() => {})
                    .finally(() => {
                        threadPollInFlight = false;
                    });
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            }

            function appendMessage(msg, isMe) {
                if (msg.id && chatMessages.querySelector(`[data-msg-id="${msg.id}"]`)) {
                    return false;
                }

                chatMessages.querySelector('.js-empty-thread')?.remove();

                if (msg.id && Number(msg.id) > lastMessageId) {
                    lastMessageId = Number(msg.id);
                }

                const div = document.createElement('div');
                div.className = `d-flex mb-2 ${isMe ? 'justify-content-end' : 'justify-content-start'}`;
                if (msg.id) div.setAttribute('data-msg-id', String(msg.id));

                let attachmentHtml = '';
                if (msg.attachment_url) {
                    const url  = escapeHtml(msg.attachment_url);
                    const name = escapeHtml(msg.attachment_name || 'Attachment');
                    if (/^image\/(jpeg|png|gif|webp)$/.test(msg.attachment_type || '')) {
                        attachmentHtml = `<div class="mb-2"><a href="${url}" target="_blank" rel="noopener"><img src="${url}" alt="${name}" class="img-fluid rounded" style="max-height: 200px;"></a></div>`;
                    } else {
                        attachmentHtml = `<div class="mb-2"><a href="${url}" class="btn btn-sm btn-outline-secondary"><i class="fi fi-rr-file"></i> ${name}</a></div>`;
                    }
                }

                div.innerHTML = `
                    <div class="card st-chat-bubble ${isMe ? 'bg-primary text-white border-0' : 'st-chat-bubble-in'} shadow-sm mb-0">
                        <div class="card-body px-3 py-2">
                            ${attachmentHtml}
                            ${msg.body ? `<p class="mb-0 small" style="white-space: pre-wrap; word-break: break-word;">${escapeHtml(msg.body)}</p>` : ''}
                            <small class="${isMe ? 'text-white-50' : 'text-muted'} d-block text-end mt-1" style="font-size: 0.66rem;">
                                ${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                            </small>
                        </div>
                    </div>
                `;
                chatMessages.appendChild(div);
                return true;
            }

            function scrollToBottom() {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Filter colleague list
            document.getElementById('people-filter')?.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                userItems.forEach(item => {
                    const name = item.querySelector('h6').innerText.toLowerCase();
                    item.classList.toggle('d-none', term !== '' && !name.includes(term));
                });
            });

            // Sync per-colleague unread badges from global unread poller
            window.addEventListener('staffee:chat-unread-update', (e) => {
                const unreadMap = e.detail?.unread_by_sender || {};
                let totalUnread = 0;

                userItems.forEach(item => {
                    const uid = item.getAttribute('data-id');
                    const badge = item.querySelector('.js-user-unread');
                    const count = String(uid) === String(currentUserId) && !document.hidden
                        ? 0
                        : Number(unreadMap[uid] || 0);
                    totalUnread += count;

                    if (badge) {
                        badge.textContent = String(count);
                        badge.classList.toggle('d-none', count <= 0);
                    }
                });

                document.title = totalUnread > 0
                    ? `(${totalUnread}) Direct Messages — Staffee`
                    : 'Direct Messages — Staffee';

                if (currentUserId && Number(unreadMap[currentUserId] || 0) > 0) {
                    pollActiveThread();
                }
            });

            // Instant delivery when Laravel Echo push event arrives
            window.addEventListener('staffee:echo-dm', (e) => {
                const msg = e.detail;
                if (!msg) return;
                if (String(currentUserId) === String(msg.from_id)) {
                    const added = appendMessage(msg, false);
                    if (added) {
                        window.StaffeeChatNotify?.playSound(false);
                        scrollToBottom();
                    }
                }
            });

            // Poll active thread every 3s regardless of Reverb status
            setInterval(pollActiveThread, 3000);

            // Open conversation directly when arriving via ?user=ID
            const openUser = new URLSearchParams(window.location.search).get('user');
            if (openUser) {
                document.querySelector(`.user-chat-item[data-id="${CSS.escape(openUser)}"]`)?.click();
            }
        });
    </script>
    @endpush
</x-app-layout>
