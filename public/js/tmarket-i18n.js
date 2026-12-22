(function () {
    'use strict';

    const locale = window.TM_LOCALE || 'ru';
    const dict = window.TM_I18N || {};
    const isKy = locale === 'ky';

    function dynamicTranslate(text) {
        let m;
        if ((m = text.match(/^(\d+)\s*шт\.?$/))) {
            return m[1] + ' даана';
        }
        if ((m = text.match(/^В наличии только (\d+) шт\. Количество уменьшено до (\d+)\.$/))) {
            return 'Бар болгону ' + m[1] + ' даана. Сан ' + m[2] + 'гө чейин азайтылды.';
        }
        if ((m = text.match(/^(.+), добро пожаловать в T-MARKET\. Аккаунт создан — теперь можно оформлять заказы\.$/))) {
            return m[1] + ', T-MARKETке кош келиңиз. Аккаунт түзүлдү — эми буйрутма тариптөөгө болот.';
        }
        if ((m = text.match(/^Код подтверждения отправлен менеджеру в Telegram для номера (.+)\. Получите код у менеджера и введите его ниже\.$/))) {
            return 'Ырастоо коду менеджерге Telegramга жөнөтүлдү: ' + m[1] + '. Кодду менеджерден алып, төмөн киргизиңиз.';
        }
        if ((m = text.match(/^Код подтверждения отправлен менеджеру в Telegram для номера (.+)\.$/))) {
            return 'Ырастоо коду менеджерге Telegramга жөнөтүлдү: ' + m[1] + '.';
        }
        if ((m = text.match(/^(\d[\d\s]*)\s*KGS$/))) {
            return m[1] + ' сом';
        }
        if ((m = text.match(/^(\d+)\s*товар(а|ов)?$/))) {
            return m[1] + ' товар';
        }
        if ((m = text.match(/^Ещё\s+(\d+)$/))) {
            return 'Дагы ' + m[1];
        }
        if ((m = text.match(/^(\d+)\s*из\s*(\d+)$/))) {
            return m[1] + ' / ' + m[2];
        }
        if ((m = text.match(/^(\d+)\s*звезда$/)) || (m = text.match(/^(\d+)\s*звезды$/)) || (m = text.match(/^(\d+)\s*звёзд$/))) {
            return m[1] + ' жылдыз';
        }
        if ((m = text.match(/^Отзывы:\s*(\d+)$/))) {
            return 'Пикирлер: ' + m[1];
        }
        return null;
    }

    function translate(text) {
        if (!isKy || typeof text !== 'string' || !text.trim()) {
            return text;
        }
        const match = text.match(/^(\s*)([\s\S]*?)(\s*)$/);
        const leading = match ? match[1] : '';
        const core = match ? match[2] : text;
        const trailing = match ? match[3] : '';
        if (!core) return text;
        let result = Object.prototype.hasOwnProperty.call(dict, core) ? dict[core] : null;
        if (result === null) {
            result = dynamicTranslate(core);
        }
        if (result === null || result === undefined) {
            return text;
        }
        return leading + result + trailing;
    }

    window.tmT = translate;
    window.tmTranslate = translate;

    const SKIP_TAGS = new Set(['SCRIPT', 'STYLE', 'TEXTAREA', 'CODE', 'PRE', 'NOSCRIPT', 'SVG']);
    const ATTRS = ['placeholder', 'title', 'aria-label', 'alt', 'data-loading-label', 'data-support-topic'];

    function translateTextNode(node) {
        if (!node || node.nodeType !== 3) return;
        const parent = node.parentElement;
        if (parent && (SKIP_TAGS.has(parent.tagName) || parent.closest('[contenteditable="true"]'))) {
            return;
        }
        const next = translate(node.nodeValue);
        if (next !== node.nodeValue) {
            node.nodeValue = next;
        }
    }

    function translateAttribute(el, name) {
        if (!el || el.nodeType !== 1 || !el.hasAttribute(name)) return;
        const value = el.getAttribute(name);
        if (!value) return;
        const next = translate(value);
        if (next !== value) {
            el.setAttribute(name, next);
        }
    }

    function translateElement(el) {
        if (!el || el.nodeType !== 1) return;
        ATTRS.forEach(function (attr) { translateAttribute(el, attr); });
    }

    function translateSubtree(root) {
        if (!root) return;
        if (root.nodeType === 3) {
            translateTextNode(root);
            return;
        }
        if (root.nodeType !== 1 && root.nodeType !== 9 && root.nodeType !== 11) return;
        if (root.nodeType === 1) {
            translateElement(root);
            if (SKIP_TAGS.has(root.tagName) || root.closest && root.closest('[contenteditable="true"]')) return;
        }
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT, {
            acceptNode: function (node) {
                if (node.nodeType === 1 && SKIP_TAGS.has(node.tagName)) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        });
        let node = walker.currentNode;
        while (node) {
            if (node.nodeType === 3) {
                translateTextNode(node);
            } else if (node.nodeType === 1) {
                translateElement(node);
            }
            node = walker.nextNode();
        }
    }

    function startObserver() {
        if (!isKy || !document.body) return;
        translateSubtree(document.body);
        if (document.title) {
            const nextTitle = translate(document.title);
            if (nextTitle !== document.title) document.title = nextTitle;
        }

        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach(function (added) {
                        translateSubtree(added);
                    });
                } else if (mutation.type === 'characterData') {
                    translateTextNode(mutation.target);
                } else if (mutation.type === 'attributes') {
                    translateAttribute(mutation.target, mutation.attributeName);
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true,
            attributeFilter: ATTRS
        });
    }

    function translateDialogText(message) {
        return typeof message === 'string' ? translate(message) : message;
    }

    const nativeAlert = window.alert;
    const nativeConfirm = window.confirm;
    const nativePrompt = window.prompt;
    window.alert = function (message) { return nativeAlert.call(window, translateDialogText(message)); };
    window.confirm = function (message) { return nativeConfirm.call(window, translateDialogText(message)); };
    window.prompt = function (message, defaultValue) { return nativePrompt.call(window, translateDialogText(message), defaultValue); };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startObserver);
    } else {
        startObserver();
    }
})();
