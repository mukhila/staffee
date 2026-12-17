/**
 * Staffee Workspace — Navigation & Command Palette Script
 */
(function () {
    const STORAGE_KEY = 'staffee_sidebar_open_groups_v2';
    const SIDEBAR_MODE_KEY = 'staffee_sidebar_mode_v1';

    function getSavedGroups() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch {
            return null;
        }
    }

    function saveGroups(ids) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        } catch {
            // ignore
        }
    }

    function initSidebarNavigation() {
        const menubar = document.getElementById('appMenubar');
        if (!menubar) return;

        const currentUrl = window.location.href.split('#')[0].split('?')[0];
        let activeLink = null;

        menubar.querySelectorAll('.st-nav-link, .st-nav-top-link').forEach((link) => {
            const href = (link.getAttribute('href') || '').split('#')[0].split('?')[0];
            if (href && (currentUrl === href || (href !== '/' && currentUrl.startsWith(href + '/')))) {
                if (!activeLink || href.length > (activeLink.getAttribute('href') || '').length) {
                    activeLink = link;
                }
            }
        });

        if (activeLink) {
            activeLink.classList.add('active');
            const parentGroup = activeLink.closest('.st-nav-group');
            if (parentGroup) {
                parentGroup.classList.add('has-active');
            }
        }

        const groups = Array.from(menubar.querySelectorAll('.st-nav-group'));
        const saved = getSavedGroups();

        groups.forEach((group) => {
            const btn = group.querySelector('.st-nav-group-btn');
            const collapseEl = group.querySelector('.collapse');
            const id = group.dataset.groupId;
            if (!btn || !collapseEl) return;

            const shouldOpen = group.classList.contains('has-active') ||
                (Array.isArray(saved) ? saved.includes(id) : group.dataset.defaultOpen === 'true');

            if (shouldOpen) {
                collapseEl.classList.add('show');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                collapseEl.classList.remove('show');
                btn.setAttribute('aria-expanded', 'false');
            }

            collapseEl.addEventListener('shown.bs.collapse', persistOpenGroups);
            collapseEl.addEventListener('hidden.bs.collapse', persistOpenGroups);
        });

        function persistOpenGroups() {
            const openIds = groups
                .filter((g) => g.querySelector('.collapse')?.classList.contains('show'))
                .map((g) => g.dataset.groupId)
                .filter(Boolean);
            saveGroups(openIds);
        }

        // Scroll active link into view cleanly
        if (activeLink) {
            setTimeout(() => {
                activeLink.scrollIntoView({ block: 'nearest' });
            }, 80);
        }
    }

    function initMobileDrawerAndMode() {
        const menubar = document.getElementById('appMenubar');
        const backdrop = document.getElementById('stSidebarBackdrop');
        const togglers = document.querySelectorAll('.app-toggler');
        if (!menubar) return;

        try {
            const savedMode = localStorage.getItem(SIDEBAR_MODE_KEY);
            if (savedMode && window.innerWidth >= 1191) {
                document.documentElement.setAttribute('data-app-sidebar', savedMode);
            }
        } catch {}

        backdrop?.addEventListener('click', () => {
            menubar.classList.remove('open');
            backdrop.classList.remove('show');
            togglers.forEach((t) => t.classList.remove('active'));
        });

        const observer = new MutationObserver(() => {
            if (window.innerWidth < 1191) {
                backdrop?.classList.toggle('show', menubar.classList.contains('open'));
            } else {
                backdrop?.classList.remove('show');
            }
        });
        observer.observe(menubar, { attributes: true, attributeFilter: ['class'] });

        const htmlObserver = new MutationObserver(() => {
            const mode = document.documentElement.getAttribute('data-app-sidebar');
            if ((mode === 'full' || mode === 'mini') && window.innerWidth >= 1191) {
                try { localStorage.setItem(SIDEBAR_MODE_KEY, mode); } catch {}
            }
        });
        htmlObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-app-sidebar'] });
    }

    function initCommandPalette() {
        const modalEl = document.getElementById('searchResultsModal');
        const inputEl = document.getElementById('stCmdSearchInput');
        const resultsEl = document.getElementById('stCmdResults');
        if (!modalEl || !inputEl || !resultsEl) return;

        function collectNavItems() {
            const items = [];
            const seen = new Set();

            document.querySelectorAll('#appMenubar a[href]').forEach((a) => {
                const href = a.getAttribute('href');
                if (!href || href === '#' || seen.has(href)) return;
                seen.add(href);

                const groupName = a.closest('.st-nav-group')?.querySelector('.st-nav-group-btn .st-nav-label')?.textContent?.trim()
                    || 'Workspace';
                const label = (a.querySelector('.st-nav-label')?.textContent || a.textContent || '').trim().replace(/\s+/g, ' ');
                const iconClass = a.querySelector('i')?.className
                    || a.closest('.st-nav-group')?.querySelector('.st-nav-group-btn i')?.className
                    || 'fi fi-rr-arrow-right';

                if (label) {
                    items.push({ label, href, category: groupName, icon: iconClass });
                }
            });

            const extraRaw = modalEl.dataset.extraItems;
            if (extraRaw) {
                try {
                    JSON.parse(extraRaw).forEach((ex) => {
                        if (ex.href && !seen.has(ex.href)) {
                            seen.add(ex.href);
                            items.push(ex);
                        }
                    });
                } catch {}
            }

            return items;
        }

        let selectedIdx = 0;

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, (m) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
        }

        function renderResults(query) {
            const allItems = collectNavItems();
            const q = (query || '').trim().toLowerCase();
            const filtered = q
                ? allItems.filter((i) => i.label.toLowerCase().includes(q) || i.category.toLowerCase().includes(q))
                : allItems.slice(0, 14);

            resultsEl.innerHTML = '';
            selectedIdx = 0;

            if (!filtered.length) {
                resultsEl.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fi fi-rr-search fs-2 text-muted opacity-50 d-block mb-2"></i>
                        <div class="fw-semibold">No matching modules or pages</div>
                        <div class="text-muted small">Try searching for tasks, payroll, leaves, or renewals</div>
                    </div>
                `;
                return;
            }

            const grouped = {};
            filtered.forEach((item) => {
                if (!grouped[item.category]) grouped[item.category] = [];
                grouped[item.category].push(item);
            });

            let flatIdx = 0;
            Object.entries(grouped).forEach(([cat, list]) => {
                const heading = document.createElement('div');
                heading.className = 'st-cmd-group-title';
                heading.textContent = cat;
                resultsEl.appendChild(heading);

                list.forEach((item) => {
                    const a = document.createElement('a');
                    a.href = item.href;
                    a.className = 'st-cmd-item' + (flatIdx === 0 ? ' is-selected' : '');
                    a.innerHTML = `
                        <i class="${escapeHtml(item.icon)}"></i>
                        <span>${escapeHtml(item.label)}</span>
                        <span class="ms-auto text-muted" style="font-size:0.72rem;">Open</span>
                    `;
                    resultsEl.appendChild(a);
                    flatIdx++;
                });
            });
        }

        modalEl.addEventListener('shown.bs.modal', () => {
            inputEl.value = '';
            renderResults('');
            inputEl.focus();
        });

        inputEl.addEventListener('input', () => renderResults(inputEl.value));

        inputEl.addEventListener('keydown', (e) => {
            const links = Array.from(resultsEl.querySelectorAll('.st-cmd-item'));
            if (!links.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIdx = (selectedIdx + 1) % links.length;
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIdx = (selectedIdx - 1 + links.length) % links.length;
            } else if (e.key === 'Enter') {
                e.preventDefault();
                const target = links[selectedIdx] || links[0];
                if (target) window.location.href = target.href;
                return;
            } else {
                return;
            }

            links.forEach((el, i) => el.classList.toggle('is-selected', i === selectedIdx));
            links[selectedIdx]?.scrollIntoView({ block: 'nearest' });
        });

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (window.bootstrap?.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(modalEl).toggle();
                }
            }
        });
    }

    function initChatNotifications() {
        const body = document.body;
        const unreadUrl = body?.dataset?.chatUnreadUrl;
        const chatIndexUrl = body?.dataset?.chatIndexUrl;
        const authUserId = body?.dataset?.authUserId;
        if (!unreadUrl || !authUserId) return;

        const SOUND_KEY = 'staffee_chat_sound_v1';
        const LAST_MSG_KEY = 'staffee_last_chat_notif_' + authUserId;
        let audioCtx = null;

        function ensureAudioContext() {
            const Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return null;
            if (!audioCtx) {
                audioCtx = new Ctx();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume().catch(() => {});
            }
            return audioCtx;
        }

        function unlockAudio() {
            ensureAudioContext();
        }

        ['pointerdown', 'keydown', 'touchstart'].forEach((evt) => {
            document.addEventListener(evt, unlockAudio, { once: true, passive: true });
        });

        function isSoundEnabled() {
            try {
                return localStorage.getItem(SOUND_KEY) !== '0';
            } catch {
                return true;
            }
        }

        function setSoundEnabled(enabled) {
            try {
                localStorage.setItem(SOUND_KEY, enabled ? '1' : '0');
            } catch {}
            if (enabled) unlockAudio();
        }

        function playSound(force = false) {
            if (!force && !isSoundEnabled()) return;
            const ctx = ensureAudioContext();
            if (!ctx) return;

            try {
                const playChime = () => {
                    const now = ctx.currentTime;
                    const notes = [880, 1174.66]; // A5 -> D6 crisp notification chime
                    notes.forEach((freq, idx) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        const start = now + idx * 0.11;
                        osc.type = 'sine';
                        osc.frequency.setValueAtTime(freq, start);
                        gain.gain.setValueAtTime(0.0001, start);
                        gain.gain.exponentialRampToValueAtTime(0.16, start + 0.015);
                        gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.24);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(start);
                        osc.stop(start + 0.25);
                    });
                };

                if (ctx.state === 'suspended') {
                    ctx.resume().then(playChime).catch(() => {});
                } else {
                    playChime();
                }
            } catch {}
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[c]));
        }

        function getToastStack() {
            let stack = document.getElementById('stChatToastStack');
            if (!stack) {
                stack = document.createElement('div');
                stack.id = 'stChatToastStack';
                stack.className = 'st-chat-toast-stack';
                stack.setAttribute('aria-live', 'polite');
                document.body.appendChild(stack);
            }
            return stack;
        }

        function showToast(msg) {
            if (!msg || !chatIndexUrl) return;
            const stack = getToastStack();
            const snippet = msg.body
                ? String(msg.body).slice(0, 90)
                : (msg.attachment_name ? 'Sent an attachment: ' + msg.attachment_name : 'Sent you a message');

            const toast = document.createElement('a');
            toast.href = chatIndexUrl + '?user=' + encodeURIComponent(msg.from_id);
            toast.className = 'st-chat-toast';
            toast.innerHTML = `
                <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;font-size:.78rem;">
                    ${escapeHtml(msg.from_initials || (msg.from_name || '?').charAt(0).toUpperCase())}
                </div>
                <div class="min-w-0 flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <span class="fw-bold small text-truncate" style="color: var(--st-text);">${escapeHtml(msg.from_name || 'New Message')}</span>
                        <span class="badge bg-success-subtle text-success" style="font-size:.62rem;">New</span>
                    </div>
                    <div class="text-muted text-truncate mt-1" style="font-size:.76rem;">${escapeHtml(snippet)}</div>
                </div>
                <button type="button" class="btn-close flex-shrink-0" style="font-size:.62rem;" aria-label="Dismiss"></button>
            `;

            const closeBtn = toast.querySelector('.btn-close');
            closeBtn?.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                toast.remove();
            });

            stack.appendChild(toast);
            while (stack.children.length > 3) {
                stack.firstElementChild?.remove();
            }
            setTimeout(() => toast.remove(), 7000);
        }

        function updateBadges(count) {
            const total = Number(count || 0);
            const headerBadge = document.getElementById('stHeaderChatBadge');
            if (headerBadge) {
                headerBadge.textContent = total > 9 ? '9+' : String(total);
                headerBadge.classList.toggle('d-none', total <= 0);
            }
            const sidebarBadge = document.getElementById('stSidebarChatBadge');
            if (sidebarBadge) {
                sidebarBadge.textContent = String(total);
                sidebarBadge.classList.toggle('d-none', total <= 0);
            }
        }

        function getLastNotifiedId() {
            try {
                return Number(sessionStorage.getItem(LAST_MSG_KEY) || 0);
            } catch {
                return 0;
            }
        }

        function setLastNotifiedId(id) {
            try {
                sessionStorage.setItem(LAST_MSG_KEY, String(id));
            } catch {}
        }

        function hasBaseline() {
            try {
                return sessionStorage.getItem(LAST_MSG_KEY) !== null;
            } catch {
                return true;
            }
        }

        function notifyIncoming(msg) {
            if (!msg || !msg.id) return;
            const msgId = Number(msg.id);
            if (msgId <= getLastNotifiedId()) return;
            setLastNotifiedId(msgId);

            const isViewingSender = String(window.StaffeeActiveChatUserId || '') === String(msg.from_id) && !document.hidden;
            if (!isViewingSender) {
                playSound(false);
                showToast(msg);
                if (document.hidden && 'Notification' in window && window.Notification.permission === 'granted') {
                    try {
                        new window.Notification(msg.from_name || 'New Direct Message', {
                            body: msg.body || (msg.attachment_name ? 'Attachment: ' + msg.attachment_name : 'New message'),
                        });
                    } catch {}
                }
            }
        }

        let pollingInFlight = false;
        function pollUnread() {
            if (pollingInFlight) return;
            pollingInFlight = true;
            fetch(unreadUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then((r) => (r.ok ? r.json() : null))
                .then((data) => {
                    if (!data) return;
                    updateBadges(data.count);
                    window.dispatchEvent(new CustomEvent('staffee:chat-unread-update', { detail: data }));

                    if (data.latest_message && data.latest_message.id) {
                        if (!hasBaseline()) {
                            setLastNotifiedId(data.latest_message.id);
                        } else {
                            notifyIncoming(data.latest_message);
                        }
                    } else if (!hasBaseline()) {
                        setLastNotifiedId(0);
                    }
                })
                .catch(() => {})
                .finally(() => {
                    pollingInFlight = false;
                });
        }

        window.StaffeeChatNotify = {
            playSound,
            unlockAudio,
            isSoundEnabled,
            setSoundEnabled,
            notifyIncoming,
            updateBadges,
            pollUnread,
        };

        // Initial check and recurring poll (every 4.5s)
        pollUnread();
        setInterval(() => {
            if (!document.hidden) pollUnread();
        }, 4500);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) pollUnread();
        });

        if (window.Echo) {
            try {
                window.Echo.private('chat.' + authUserId).listen('MessageSent', (e) => {
                    if (!e || !e.message) return;
                    pollUnread();
                    window.dispatchEvent(new CustomEvent('staffee:echo-dm', { detail: e.message }));
                });
            } catch {}
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        initSidebarNavigation();
        initMobileDrawerAndMode();
        initCommandPalette();
        initChatNotifications();
    });
})();
