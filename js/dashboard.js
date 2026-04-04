// CampusConnect Dashboard & Sidebar JS
// Handles sidebar toggle, notifications, profile dropdown, theme, accessibility

(function() {
    'use strict';

    // Reduce motion detection
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.body.classList.add('reduce-motion');
    }

    // Theme toggle persistence
    if (localStorage.getItem('theme') === 'light') {
        document.body.classList.add('light-mode');
    }

    // Sidebar Mobile Toggle
    function initSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        const hamburger = document.querySelector('.hamburger-btn, #mobile-hamburger, body::before');
        let isSidebarOpen = window.innerWidth > 768;

        function toggleSidebar() {
            isSidebarOpen = !isSidebarOpen;
            if (isSidebarOpen) {
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('sidebar-collapsed');
            } else {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
            }
        }

        if (hamburger) {
            hamburger.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleSidebar();
            });
        }

        // Window resize handler
        window.addEventListener('resize', () => {
            const wideScreen = window.innerWidth > 768;
            if (wideScreen && !isSidebarOpen) {
                toggleSidebar();
            } else if (!wideScreen && isSidebarOpen) {
                toggleSidebar();
            }
        });

        // Overlay click to close
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !hamburger?.contains(e.target) && !isSidebarOpen) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
            }
        });
    }

    // Profile Dropdown
    function initProfileDropdown() {
        const wrapper = document.querySelector('.profile-dropdown-wrapper');
        const dropdown = document.getElementById('profileDropdown');

        if (!wrapper || !dropdown) return;

        wrapper.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        document.addEventListener('click', () => {
            dropdown.classList.remove('show');
        });
    }

    // Notification System (Enhanced)
    let notifPolling;
    function initNotifications() {
        const bell = document.querySelector('.notification, .notif-bell');
        const cardBadge = document.getElementById('cardBadge');
        const topBadge = document.querySelector('.badge');
        const notifCard = document.getElementById('notifCard');

        if (!bell) return;

        // Toggle dropdown
        bell.addEventListener('click', (e) => {
            e.stopPropagation();
            const dropdown = document.querySelector('.notif-dropdown, #dropdown');
            if (dropdown) {
                dropdown.classList.toggle('open');
                document.querySelector('.notif-overlay')?.classList.toggle('active');
            }
        });

        // Card click handler
        if (notifCard) {
            notifCard.addEventListener('click', () => {
                bell.click(); // Trigger bell
            });
        }

        // Mark all read
        const markAllBtn = document.querySelector('.mark-all-btn');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', () => {
                fetch('../notification/mark_read.php', { method: 'POST' })
                    .then(() => location.reload())
                    .catch(console.error);
            });
        }

        // Polling (30s interval)
        function updateBadges(unread) {
            const count = unread > 99 ? '99+' : unread;
            if (cardBadge) cardBadge.textContent = unread > 0 ? `${unread} unread` : 'All caught up ✓';
            if (topBadge) {
                topBadge.textContent = count;
                topBadge.classList.toggle('hidden', unread === 0);
            }
        }

        fetch('../notification/fetch.php')
            .then(res => res.json())
            .then(data => updateBadges(data.unread || 0))
            .catch(console.error);

        // Poll every 30s
        notifPolling = setInterval(() => {
            fetch('../notification/fetch.php')
                .then(res => res.json())
                .then(data => updateBadges(data.unread || 0))
                .catch(console.error);
        }, 30000);
    }

    // Event Card Clicks
    function initEventCards() {
        document.querySelectorAll('.event-card').forEach(card => {
            card.addEventListener('click', () => {
                const noticeTitle = card.querySelector('.event-details p')?.textContent;
                // Navigate to notice view with title search or ID if available
                window.open('../notices/view.php', '_self');
            });
        });
    }

    // Theme Toggle
    function initThemeToggle() {
        const toggle = document.getElementById('theme-toggle');
        if (toggle) {
            toggle.addEventListener('click', () => {
                document.body.classList.toggle('light-mode');
                localStorage.setItem('theme', document.body.classList.contains('light-mode') ? 'light' : 'dark');
            });
        }
    }

    // Initialize everything
    document.addEventListener('DOMContentLoaded', () => {
        initSidebar();
        initProfileDropdown();
        initNotifications();
        initEventCards();
        initThemeToggle();
    });

    // Cleanup polling on page unload
    window.addEventListener('beforeunload', () => {
        if (notifPolling) clearInterval(notifPolling);
    });

})();

