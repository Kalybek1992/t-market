(() => {
    'use strict';

    const root = document.querySelector('.tm-page-notifications');
    if (!root) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const items = Array.from(root.querySelectorAll('[data-notification]'));
    const filterButtons = Array.from(root.querySelectorAll('[data-notification-filter]'));
    const filterAllButtons = Array.from(root.querySelectorAll('[data-notification-filter-all]'));
    const emptyFilter = root.querySelector('[data-notifications-empty-filter]');
    const readAllButton = root.querySelector('[data-notifications-read-all]');
    const readAllLabel = root.querySelector('[data-read-all-label]');
    const unreadTotals = Array.from(root.querySelectorAll('[data-unread-total]'));
    const unreadBigTotals = Array.from(root.querySelectorAll('[data-unread-total-big]'));
    const unreadSummaries = Array.from(root.querySelectorAll('[data-unread-summary]'));

    let currentFilter = 'all';

    function getUnreadCount() {
        return items.filter(item => item.classList.contains('is-unread')).length;
    }

    function syncHeaderBadge(count) {
        document.querySelectorAll('[data-notifications-badge]').forEach(badge => {
            badge.textContent = String(count);
            badge.classList.toggle('active', count > 0);
        });
        document.querySelectorAll('[data-cabinet-badge="notifications"]').forEach(badge => {
            badge.textContent = String(count);
            badge.hidden = count <= 0;
        });
    }

    function syncUnreadUi() {
        const count = getUnreadCount();

        unreadTotals.forEach(el => { el.textContent = String(count); });
        unreadBigTotals.forEach(el => { el.textContent = String(count); });
        unreadSummaries.forEach(el => { el.hidden = count === 0; });
        syncHeaderBadge(count);

        if (readAllButton) {
            const noUnread = count === 0;
            readAllButton.disabled = noUnread || readAllButton.classList.contains('is-loading');
            if (readAllLabel) {
                readAllLabel.textContent = noUnread ? 'Все прочитано' : 'Прочитать все';
            }
        }
    }

    function applyFilter(filter) {
        currentFilter = filter;

        filterButtons.forEach(button => {
            const isActive = (button.dataset.notificationFilter || 'all') === filter;
            button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        let visibleCount = 0;
        items.forEach(item => {
            const show = filter === 'all' || item.dataset.notificationCategory === filter;
            item.hidden = !show;
            if (show) visibleCount++;
        });

        if (emptyFilter) {
            emptyFilter.hidden = items.length === 0 || visibleCount > 0;
        }
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            applyFilter(button.dataset.notificationFilter || 'all');
        });
    });

    filterAllButtons.forEach(button => {
        button.addEventListener('click', () => applyFilter('all'));
    });

    function postJson(url, payload) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload || {})
        }).then(response => {
            if (!response.ok) throw new Error('request_failed');
            return response.json().catch(() => ({}));
        });
    }

    if (readAllButton) {
        readAllButton.addEventListener('click', () => {
            if (readAllButton.disabled || readAllButton.classList.contains('is-loading')) return;

            readAllButton.classList.add('is-loading');
            readAllButton.disabled = true;

            postJson('/notifications/read-all', {})
                .then(() => {
                    items.forEach(item => {
                        item.classList.remove('is-unread');
                        item.dataset.notificationUnread = '0';
                    });
                })
                .catch(() => {})
                .finally(() => {
                    readAllButton.classList.remove('is-loading');
                    syncUnreadUi();
                });
        });
    }

    items.forEach(item => {
        item.addEventListener('click', event => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
            if (!item.classList.contains('is-unread')) return;

            event.preventDefault();

            const href = item.getAttribute('href') || '/notifications';
            const id = parseInt(item.dataset.notificationId || '0', 10) || 0;

            item.classList.remove('is-unread');
            item.dataset.notificationUnread = '0';
            syncUnreadUi();

            const navigate = () => {
                window.location.href = href;
            };

            if (!id) {
                navigate();
                return;
            }

            postJson('/notifications/read', { id: id })
                .catch(() => {})
                .finally(navigate);
        });
    });

    applyFilter(currentFilter);
    syncUnreadUi();
})();
