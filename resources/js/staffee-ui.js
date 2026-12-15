/**
 * Staffee Precision Workspace — Interactive Shell Behaviors
 * - Collapsible sidebar accordion with persisted group state
 * - Sidebar live quick-filter
 * - Mobile sidebar drawer + backdrop
 * - Global Command Search (Ctrl+K / Cmd+K) powered by user-accessible routes
 */
(function () {
    const STORAGE_KEY = 'staffee_sidebar_open_groups_v1';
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
            // ignore storage errors
        }
    }

    function initSidebarGroups() {
        const groups = Array.from(document.querySelectorAll('.st-nav-group'));
        if (!groups.length) return;

        const currentUrl = window.location.href.split('#')[0].split('?')[0];
        let activeLink = null;

        document.querySelectorAll('.st-nav-link, .st-nav-top-link').forEach((link) => {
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

        const saved = getSavedGroups();

        groups.forEach((group) => {
            const btn = group.querySelector('.st-nav-group-btn');
            const sublist = group.querySelector('.st-nav-sublist');
            const id = group.dataset.groupId;
            if (!btn || !sublist) return;

            const shouldOpen = group.classList.contains('has-active') ||
                (Array.isArray(saved) ? saved.includes(id) : group.dataset.defaultOpen === 'true');

            setGroupState(btn, sublist, shouldOpen, false);

            btn.addEventListener('click', () => {
                const isOpen = btn.getAttribute('aria-expanded') === 'true';
                setGroupState(btn, sublist, !isOpen, true);
            });
        });

        function setGroupState(btn, sublist, open, persist) {
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            sublist.style.display = open ? 'block' : 'none';
            if (persist) {
                const openIds = groups
                    .filter((g) => g.querySelector('.st-nav-group-btn')?.getAttribute('aria-expanded') === 'true')
                    .map((g) => g.dataset.groupId)
                    .filter(Boolean);
                saveGroups(openIds);
            }
        }
    }

    function initSidebarFilter() {
        const input = document.getElementById('stSidebarFilter');
        if (!input) return;

        const groups = Array.from(document.querySelectorAll('.st-nav-group'));
        const topLinks = Array.from(document.querySelectorAll('.st-nav-top-link'));
        const sections = Array.from(document.querySelectorAll('.st-nav-section-label'));

        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();

            if (!q) {
                groups.forEach((g) => {
                    g.style.display = '';
                    g.querySelectorAll('.st-nav-sublist li').forEach((li) => (li.style.display = ''));
                    const btn = g.querySelector('.st-nav-group-btn');
                    const sublist = g.querySelector('.st-nav-sublist');
                    if (btn && sublist) {
                        const expanded = btn.getAttribute('aria-expanded') === 'true';
                        sublist.style.display = expanded ? 'block' : 'none';
                    }
                });
                topLinks.forEach((el) => (el.style.display = ''));
                sections.forEach((el) => (el.style.display = ''));
                return;
            }

            sections.forEach((el) => (el.style.display = 'none'));

            topLinks.forEach((link) => {
                const match = link.textContent.toLowerCase().includes(q);
                link.style.display = match ? '' : 'none';
            });

            groups.forEach((group) => {
                const items = Array.from(group.querySelectorAll('.st-nav-sublist li'));
                const groupMatch = (group.querySelector('.st-nav-group-btn')?.textContent || '').toLowerCase().includes(q);
                let anyMatch = false;

                items.forEach((li) => {
                    const text = li.textContent.toLowerCase();
                    const visible = groupMatch || text.includes(q);
                    li.style.display = visible ? '' : 'none';
                    if (visible) anyMatch = true;
                });

                group.style.display = anyMatch ? '' : 'none';
                const sublist = group.querySelector('.st-nav-sublist');
                if (sublist && anyMatch) {
                    sublist.style.display = 'block';
                }
            });
        });
    }

    function initMobileDrawerAndMode() {
        const menubar = document.getElementById('appMenubar');
        const backdrop = document.getElementById('stSidebarBackdrop');
        const togglers = document.querySelectorAll('.app-toggler');

        if (!menubar) return;

        // Restore desktop mini/full mode
        try {
            const savedMode = localStorage.getItem(SIDEBAR_MODE_KEY);
            if (savedMode && window.innerWidth >= 1191) {
                document.documentElement.setAttribute('data-app-sidebar', savedMode);
            }
        } catch {
            // ignore
        }

        const closeDrawer = () => {
            menubar.classList.remove('open');
            backdrop?.classList.remove('show');
            togglers.forEach((t) => t.classList.remove('active'));
        };

        backdrop?.addEventListener('click', closeDrawer);

        // Observe class changes on menubar so backdrop stays in sync with GXON's main.js
        const observer = new MutationObserver(() => {
            if (window.innerWidth < 1191) {
                backdrop?.classList.toggle('show', menubar.classList.contains('open'));
            } else {
                backdrop?.classList.remove('show');
                const mode = document.documentElement.getAttribute('data-app-sidebar');
                if (mode === 'full' || mode === 'mini') {
                    try { localStorage.setItem(SIDEBAR_MODE_KEY, mode); } catch {}
                }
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

        // Collect all navigable items directly from the rendered sidebar (already permission-filtered!)
        function collectNavItems() {
            const items = [];
            const seen = new Set();

            document.querySelectorAll('#appMenubar a[href]').forEach((a) => {
                const href = a.getAttribute('href');
                if (!href || href === '#') return;
                if (seen.has(href)) return;
                seen.add(href);

                const groupName = a.closest('.st-nav-group')?.querySelector('.st-nav-group-btn .st-nav-label')?.textContent?.trim()
                    || 'General';
                const label = (a.querySelector('.st-nav-label')?.textContent || a.textContent || '').trim().replace(/\s+/g, ' ');
                const iconClass = a.querySelector('i')?.className
                    || a.closest('.st-nav-group')?.querySelector('.st-nav-group-btn i')?.className
                    || 'fi fi-rr-arrow-right';

                if (label) {
                    items.push({ label, href, category: groupName, icon: iconClass });
                }
            });

            // Also include extra quick actions from data attribute if provided
            const extraRaw = modalEl.dataset.extraItems;
            if (extraRaw) {
                try {
                    const extras = JSON.parse(extraRaw);
                    extras.forEach((ex) => {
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
                        <div class="text-muted small">Try searching for tasks, payroll, leaves, or staff</div>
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
                    a.dataset.idx = String(flatIdx);
                    a.innerHTML = `
                        <i class="${item.icon}"></i>
                        <span>${escapeHtml(item.label)}</span>
                        <span class="ms-auto text-muted" style="font-size:0.72rem;">Jump ↵</span>
                    `;
                    resultsEl.appendChild(a);
                    flatIdx++;
                });
            });
        }

        function escapeHtml(str) {
            return str.replace(/[&<>"']/g, (m) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[m]));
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

        // Ctrl+K / Cmd+K shortcut
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if (window.bootstrap?.Modal) {
                    const instance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
                    instance.toggle();
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initSidebarGroups();
        initSidebarFilter();
        initMobileDrawerAndMode();
        initCommandPalette();
    });
})();
