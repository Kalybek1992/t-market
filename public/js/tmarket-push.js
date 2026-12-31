(() => {
    'use strict';

    const config = window.TM_PUSH_CONFIG || null;
    if (!config) return;

    const supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
    const toggles = Array.from(document.querySelectorAll('[data-push-toggle]'));
    const labels = Array.from(document.querySelectorAll('[data-push-label]'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const androidApp = /android-app/i.test(document.referrer || '') || window.location.search.includes('source=android-app');
    let registration = null;
    let busy = false;

    function setLabel(text) {
        labels.forEach((el) => { el.textContent = text; });
    }

    function updateButtons(state) {
        toggles.forEach((button) => {
            if (!supported || !config.userId || !config.publicKey) {
                button.hidden = true;
                return;
            }
            button.hidden = false;
            button.disabled = state === 'busy' || state === 'granted' || state === 'denied';
            button.setAttribute('aria-pressed', state === 'granted' ? 'true' : 'false');
            if (state === 'granted') setLabel('Уведомления включены');
            else if (state === 'denied') setLabel('Уведомления заблокированы');
            else if (state === 'busy') setLabel('Подключаем…');
            else setLabel('Включить уведомления');
        });
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    async function getRegistration() {
        if (registration) return registration;
        if (!supported) return null;
        try {
            registration = await navigator.serviceWorker.register(config.swUrl || '/sw.js', { scope: '/' });
            return registration;
        } catch (error) {
            return null;
        }
    }

    async function syncSubscription(subscription) {
        const json = subscription.toJSON ? subscription.toJSON() : subscription;
        const payload = {
            endpoint: json.endpoint,
            keys: {
                p256dh: json.keys?.p256dh || '',
                auth: json.keys?.auth || ''
            }
        };
        const response = await fetch(config.subscribeUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });
        if (!response.ok) throw new Error('push_subscribe_failed');
        return response.json().catch(() => ({}));
    }

    async function subscribe() {
        const reg = await getRegistration();
        if (!reg) throw new Error('sw_unavailable');
        let subscription = await reg.pushManager.getSubscription();
        if (!subscription) {
            subscription = await reg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(config.publicKey)
            });
        }
        await syncSubscription(subscription);
        return subscription;
    }

    async function enableFromUser() {
        if (!supported || !config.userId || busy) return;
        const permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            updateButtons(permission === 'denied' ? 'denied' : 'default');
            return;
        }
        updateButtons('busy');
        try {
            await subscribe();
            updateButtons('granted');
        } catch (error) {
            updateButtons('default');
        }
    }

    toggles.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            enableFromUser();
        });
    });

    async function init() {
        if (!supported) {
            updateButtons('unsupported');
            return;
        }
        const reg = await getRegistration();
        if (!reg) {
            updateButtons('unsupported');
            return;
        }
        if (!config.userId || !config.publicKey) {
            updateButtons('unsupported');
            return;
        }

        const existing = await reg.pushManager.getSubscription().catch(() => null);
        if (existing) {
            if (Notification.permission === 'granted') {
                try { await syncSubscription(existing); } catch (error) {}
                updateButtons('granted');
            } else {
                updateButtons(Notification.permission === 'denied' ? 'denied' : 'default');
            }
            return;
        }

        if (Notification.permission === 'granted') {
            updateButtons('busy');
            try {
                await subscribe();
                updateButtons('granted');
            } catch (error) {
                updateButtons('default');
            }
            return;
        }
        if (Notification.permission === 'denied') {
            updateButtons('denied');
            return;
        }
        updateButtons('default');

        // В установленном приложении/TWA разрешение на уведомления обычно уже делегировано.
        if (standalone || androidApp) {
            try {
                const permission = await Notification.requestPermission();
                if (permission === 'granted') {
                    updateButtons('busy');
                    await subscribe();
                    updateButtons('granted');
                } else {
                    updateButtons(permission === 'denied' ? 'denied' : 'default');
                }
            } catch (error) {
                updateButtons('default');
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
