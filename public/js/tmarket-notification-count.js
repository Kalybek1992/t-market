(() => {
    'use strict';

    const notificationBadges = Array.from(document.querySelectorAll('[data-notifications-badge]'));
    const orderBadges = Array.from(document.querySelectorAll('[data-cabinet-badge="orders"]'));
    const cabinetNotificationBadges = Array.from(document.querySelectorAll('[data-cabinet-badge="notifications"]'));
    const supportBadges = Array.from(document.querySelectorAll('[data-cabinet-badge="support"]'));
    const operatorSupportBadges = Array.from(document.querySelectorAll('[data-support-operator-badge]'));
    const cabinetRoot = document.querySelector('[data-cabinet-root]');
    let previousNotificationCount = cabinetRoot
        ? Math.max(0, Number(cabinetRoot.dataset.notificationsUnread) || 0)
        : null;
    if (!notificationBadges.length && !orderBadges.length && !cabinetNotificationBadges.length && !supportBadges.length && !operatorSupportBadges.length) return;

    let loading = false;

    const setBadges = (badges, count, capAt99 = false) => {
        const safeCount = Math.max(0, Number(count) || 0);
        badges.forEach((badge) => {
            badge.textContent = capAt99 && safeCount > 99 ? '99+' : String(safeCount);
            badge.classList.toggle('active', safeCount > 0);
            if (badge.hasAttribute('hidden') || badge.closest('[data-cabinet-badge]')) {
                badge.hidden = safeCount === 0;
            }
        });
    };

    const refresh = async () => {
        if (loading || document.visibilityState === 'hidden') return;
        loading = true;
        try {
            const response = await fetch('/notifications/unread-count', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store'
            });
            if (!response.ok) return;
            const counts = await response.json();
            const notificationCount = Math.max(0, Number(counts.notifications) || 0);
            setBadges(notificationBadges, notificationCount, true);
            setBadges(cabinetNotificationBadges, notificationCount, true);
            setBadges(orderBadges, counts.orders, true);
            setBadges(supportBadges, counts.support);
            setBadges(operatorSupportBadges, counts.support_operator);
            if (cabinetRoot) {
                const currentTab = cabinetRoot.dataset.currentTab || '';
                if (currentTab === 'notifications' && previousNotificationCount !== null && notificationCount > previousNotificationCount) {
                    window.location.reload();
                    return;
                }
                cabinetRoot.dataset.notificationsUnread = String(notificationCount);
                previousNotificationCount = notificationCount;
            }
        } catch (_) {
            // Keep the server-rendered counters if the refresh fails.
        } finally {
            loading = false;
        }
    };

    window.setInterval(refresh, 10000);
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') refresh();
    });
})();
