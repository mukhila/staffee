<x-app-layout>
    <div class="container-fluid px-lg-4">
        <div class="card overflow-hidden mb-0" style="height: calc(100vh - 140px); min-height: 520px;">
            <div class="row g-0 h-100">
                <!-- Users List -->
                <div class="col-md-4 col-lg-3 border-end d-flex flex-column h-100" style="background: var(--st-surface);">
                    <div class="p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 fw-bold">Direct Messages</h5>
                            <div class="d-flex gap-1">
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
                    <div class="list-group list-group-flush overflow-auto flex-grow-1">
                        @foreach($users as $user)
                            <a href="#" class="list-group-item list-group-item-action user-chat-item py-2 px-3" data-id="{{ $user->id }}">
                                <div class="d-flex align-items-center gap-2">
                                    @if($user->avatar_url)
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover flex-shrink-0" width="36" height="36">
                                    @else
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;font-size:.78rem;">
                                            {{ $user->avatar_initials }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <h6 class="mb-0 small fw-semibold text-truncate">{{ $user->name }}</h6>
                                        <small class="text-muted text-truncate d-block" style="font-size:.72rem;">{{ $user->designation ?: ucfirst($user->role) }}</small>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Chat Area -->
                <div class="col-md-8 col-lg-9 d-flex flex-column h-100">
                    <div class="p-3 border-bottom d-none align-items-center" id="chat-header" style="background: var(--st-surface); display: flex;">
                        <h6 class="mb-0 fw-bold" id="chat-user-name">Select a colleague</h6>
                    </div>

                    <div class="flex-grow-1 p-3 overflow-auto" id="chat-messages" style="background: var(--st-surface-subtle);">
                        <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted">
                            <i class="fi fi-rr-comment-alt fs-1 opacity-25 mb-2"></i>
                            <div class="fw-medium">Select a colleague to start chatting</div>
                        </div>
                    </div>

                    <div class="p-3 border-top d-none" id="chat-input-area" style="background: var(--st-surface);">
                        <form id="chat-form" class="d-flex gap-2 align-items-center" enctype="multipart/form-data">
                            <input type="hidden" id="chat-to-id">

                            <label for="attachment-input" class="btn btn-outline-secondary btn-sm mb-0" style="cursor: pointer;" title="Attach file">
                                <i class="fi fi-rr-clip"></i>
                            </label>
                            <input type="file" id="attachment-input" class="d-none" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.txt,.csv,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip">

                            <button type="button" class="btn btn-outline-secondary btn-sm" id="emoji-btn" title="Emoji">
                                <i class="fi fi-rr-smile"></i>
                            </button>

                            <input type="text" class="form-control" id="message-input" placeholder="Type a message…" autocomplete="off">

                            <button type="submit" class="btn btn-primary">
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chat Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Background Color</label>
                        <input type="color" class="form-control form-control-color" id="chat-bg-color" value="#f8f9fa">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Background Image URL (Optional)</label>
                        <input type="text" class="form-control" id="chat-bg-image" placeholder="https://example.com/image.jpg">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="save-chat-settings">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script type="module">
        import { createPopup } from 'https://unpkg.com/@picmo/popup-picker@latest/dist/index.js?module';

        document.addEventListener('DOMContentLoaded', function () {
            const userItems = document.querySelectorAll('.user-chat-item');
            const chatHeader = document.getElementById('chat-header');
            const chatUserName = document.getElementById('chat-user-name');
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

            let currentUserId = null;

            // Emoji Picker
            const picker = createPopup({}, {
                referenceElement: emojiBtn,
                triggerElement: emojiBtn,
                position: 'top-start'
            });

            emojiBtn.addEventListener('click', () => {
                picker.toggle();
            });

            picker.addEventListener('emoji:select', (selection) => {
                messageInput.value += selection.emoji;
            });

            // Settings
            const savedBgColor = localStorage.getItem('chatBgColor');
            const savedBgImage = localStorage.getItem('chatBgImage');
            
            if (savedBgColor) chatMessages.style.backgroundColor = savedBgColor;
            if (savedBgImage) chatMessages.style.backgroundImage = `url(${savedBgImage})`;
            if (savedBgImage) chatMessages.style.backgroundSize = 'cover';

            // Add Settings Button to Header
            const settingsBtn = document.createElement('button');
            settingsBtn.className = 'btn btn-sm btn-light ms-auto';
            settingsBtn.innerHTML = '<i class="fi fi-rr-settings"></i>';
            settingsBtn.onclick = () => new bootstrap.Modal(document.getElementById('chatSettingsModal')).show();
            chatHeader.appendChild(settingsBtn);

            document.getElementById('save-chat-settings').addEventListener('click', () => {
                const color = document.getElementById('chat-bg-color').value;
                const image = document.getElementById('chat-bg-image').value;

                localStorage.setItem('chatBgColor', color);
                localStorage.setItem('chatBgImage', image);

                chatMessages.style.backgroundColor = color;
                if (image) {
                    chatMessages.style.backgroundImage = `url(${image})`;
                    chatMessages.style.backgroundSize = 'cover';
                } else {
                    chatMessages.style.backgroundImage = 'none';
                }
                
                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('chatSettingsModal')).hide();
            });

            // File Handling
            attachmentInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    filePreview.classList.remove('d-none');
                    fileNameSpan.textContent = this.files[0].name;
                }
            });

            removeFileBtn.addEventListener('click', function() {
                attachmentInput.value = '';
                filePreview.classList.add('d-none');
            });

            userItems.forEach(item => {
                item.addEventListener('click', function (e) {
                    e.preventDefault();
                    userItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');

                    const userId = this.getAttribute('data-id');
                    const userName = this.querySelector('h6').innerText;

                    currentUserId = userId;
                    chatToId.value = userId;
                    chatUserName.innerText = userName;
                    
                    chatHeader.classList.remove('d-none');
                    chatInputArea.classList.remove('d-none');
                    
                    loadMessages(userId);
                });
            });

            chatForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const message = messageInput.value;
                const file = attachmentInput.files[0];

                if (!message && !file) return;

                const formData = new FormData();
                formData.append('to_id', currentUserId);
                if (message) formData.append('body', message);
                if (file) formData.append('attachment', file);

                fetch('{{ route("chat.send") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                        // Content-Type not set for FormData
                    },
                    body: formData
                })
                .then(response => response.json().then(data => ({ ok: response.ok, data })))
                .then(({ ok, data }) => {
                    if (!ok || data.error) {
                        // Show the first validation message, e.g. a blocked file type.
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
                chatMessages.innerHTML = '<div class="text-center p-3">Loading...</div>';
                
                fetch(`{{ url('chat/messages') }}/${userId}`)
                    .then(response => response.json())
                    .then(messages => {
                        chatMessages.innerHTML = '';
                        if (messages.length === 0) {
                            chatMessages.innerHTML = '<div class="text-center text-muted p-3">No messages yet</div>';
                        } else {
                            messages.forEach(msg => {
                                const isMe = msg.from_id == {{ Auth::id() }};
                                appendMessage(msg, isMe);
                            });
                        }
                        scrollToBottom();
                    });
            }

            // Message text is user input: always escape it before it goes into the page.
            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            }

            function appendMessage(msg, isMe) {
                const div = document.createElement('div');
                div.className = `d-flex mb-3 ${isMe ? 'justify-content-end' : 'justify-content-start'}`;

                let attachmentHtml = '';
                if (msg.attachment_url) {
                    const url  = escapeHtml(msg.attachment_url);
                    const name = escapeHtml(msg.attachment_name || 'Attachment');
                    if (/^image\/(jpeg|png|gif|webp)$/.test(msg.attachment_type || '')) {
                        attachmentHtml = `<div class="mb-2"><a href="${url}" target="_blank" rel="noopener"><img src="${url}" alt="${name}" class="img-fluid rounded" style="max-height: 200px;"></a></div>`;
                    } else {
                        attachmentHtml = `<div class="mb-2"><a href="${url}" class="btn btn-sm btn-light"><i class="fi fi-rr-file"></i> ${name}</a></div>`;
                    }
                }

                div.innerHTML = `
                    <div class="card ${isMe ? 'bg-primary text-white' : 'bg-white'} shadow-sm" style="max-width: 70%;">
                        <div class="card-body p-2">
                            ${attachmentHtml}
                            <p class="mb-0" style="white-space: pre-wrap; word-break: break-word;">${escapeHtml(msg.body)}</p>
                            <small class="${isMe ? 'text-white-50' : 'text-muted'} d-block text-end mt-1" style="font-size: 0.7rem;">
                                ${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                            </small>
                        </div>
                    </div>
                `;
                chatMessages.appendChild(div);
            }

            function scrollToBottom() {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            // Filter the people list as you type.
            document.getElementById('people-filter')?.addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                userItems.forEach(item => {
                    const name = item.querySelector('h6').innerText.toLowerCase();
                    item.classList.toggle('d-none', term !== '' && !name.includes(term));
                });
            });

            // Open a conversation straight away when arriving from search (?user=ID).
            const openUser = new URLSearchParams(window.location.search).get('user');
            if (openUser) {
                document.querySelector(`.user-chat-item[data-id="${CSS.escape(openUser)}"]`)?.click();
            }
            
            // Listen for new messages
            if (window.Echo) {
                window.Echo.private('chat.{{ Auth::id() }}')
                    .listen('MessageSent', (e) => {
                        console.log('Message received:', e);
                        if (currentUserId == e.message.from_id) {
                            appendMessage(e.message, false);
                            scrollToBottom();
                        } else {
                            // Optional: Show notification or highlight user in list
                        }
                    });
            } else {
                console.warn('Laravel Echo is not initialized. Real-time updates will not work.');
            }
        });
    </script>
    @endpush
</x-app-layout>
