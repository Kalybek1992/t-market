(function () {
    'use strict';

    if (typeof document === 'undefined') return;

    var uid = 0;
    var currentOpen = null;

    function normalizeText(value) {
        return String(value || '').replace(/\s+/g, ' ').trim();
    }

    function escapeId(value) {
        if (window.CSS && typeof window.CSS.escape === 'function') return window.CSS.escape(value);
        return String(value).replace(/["\\]/g, '\\$&');
    }

    function enhanceSelect(select) {
        if (!select || select.dataset.tmSelectReady === '1') return;
        if (!select.classList.contains('tm-input--select')) return;
        if (select.multiple || select.size > 1) return;
        if (!select.parentNode) return;

        select.dataset.tmSelectReady = '1';
        uid += 1;
        var menuId = 'tm-select-menu-' + uid;

        var originalClasses = select.className;
        select.classList.add('tm-select-native');
        select.setAttribute('aria-hidden', 'true');
        select.setAttribute('tabindex', '-1');

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = originalClasses + ' tm-select-trigger';
        trigger.setAttribute('role', 'combobox');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', menuId);
        trigger.setAttribute('aria-autocomplete', 'none');
        trigger.setAttribute('data-tm-select-trigger', '1');
        var damage = document.createElement('span');
        damage.className = 'tm-select-trigger__label';
        trigger.appendChild(damage);

        var label = null;
        if (select.id) {
            label = document.querySelector('label[for="' + escapeId(select.id) + '"]');
        }
        if (!label) label = select.closest('label');

        if (label) {
            if (!label.id) label.id = (select.id || ('tm-select-' + uid)) + '-label';
            trigger.setAttribute('aria-labelledby', label.id);
        } else {
            var ariaLabel = select.getAttribute('aria-label') || select.getAttribute('title');
            if (ariaLabel) trigger.setAttribute('aria-label', ariaLabel);
        }
        if (select.required) trigger.setAttribute('aria-required', 'true');

        var menu = document.createElement('ul');
        menu.className = 'tm-select-menu';
        menu.id = menuId;
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;
        document.body.appendChild(menu);

        select.parentNode.insertBefore(trigger, select.nextSibling);

        var isOpen = false;
        var activeIndex = -1;
        var optionNodes = [];
        var lastState = '';
        var typeBuffer = '';
        var typeTimer = null;

        function optionsList() {
            return Array.prototype.slice.call(select.options || []);
        }

        function selectedOption() {
            return select.selectedIndex >= 0 ? select.options[select.selectedIndex] || null : null;
        }

        function stateKey() {
            var options = optionsList();
            var selected = selectedOption();
            var parts = [
                select.disabled ? '1' : '0',
                select.value,
                selected ? normalizeText(selected.textContent) : '',
                selected && selected.disabled ? '1' : '0',
                select.required ? '1' : '0',
                select.getAttribute('aria-invalid') || '',
                String(options.length)
            ];
            for (var i = 0; i < options.length; i++) {
                parts.push([
                    options[i].value,
                    normalizeText(options[i].textContent),
                    options[i].disabled ? '1' : '0',
                    options[i].selected ? '1' : '0'
                ].join('\u001f'));
            }
            return parts.join('\u001d');
        }

        function findEnabled(start, step) {
            var options = select.options || [];
            var total = options.length;
            if (!total) return -1;
            var index = start;
            for (var count = 0; count < total; count++) {
                if (index < 0) index = total - 1;
                if (index >= total) index = 0;
                if (!options[index].disabled) return index;
                index += step;
            }
            return -1;
        }

        function setActive(index, shouldScroll) {
            if (index < 0 || index >= optionNodes.length) return;
            var option = select.options[index];
            if (!option || option.disabled) return;
            activeIndex = index;
            for (var i = 0; i < optionNodes.length; i++) {
                optionNodes[i].classList.toggle('is-active', i === index);
            }
            trigger.setAttribute('aria-activedescendant', optionNodes[index].id);
            if (shouldScroll && optionNodes[index].scrollIntoView) {
                optionNodes[index].scrollIntoView({ block: 'nearest' });
            }
        }

        function moveActive(step) {
            var next = findEnabled(activeIndex + step, step);
            if (next >= 0) setActive(next, true);
        }

        function resetTypeBuffer() {
            typeBuffer = '';
            if (typeTimer) {
                window.clearTimeout(typeTimer);
                typeTimer = null;
            }
        }

        function selectByType(character) {
            var key = String(character || '').toLowerCase();
            if (!key) return;
            if (typeBuffer && typeBuffer.slice(-1) !== key && typeBuffer.length > 1) {
                typeBuffer = '';
            }
            typeBuffer += key;
            if (typeTimer) window.clearTimeout(typeTimer);
            typeTimer = window.setTimeout(resetTypeBuffer, 700);

            var options = select.options || [];
            var start = typeBuffer.length === 1 ? activeIndex + 1 : activeIndex;
            if (start < 0) start = 0;
            for (var count = 0; count < options.length; count++) {
                var index = (start + count) % options.length;
                if (options[index].disabled) continue;
                var text = normalizeText(options[index].textContent).toLowerCase();
                if (text.indexOf(typeBuffer) === 0) {
                    if (isOpen) setActive(index, true);
                    else if (select.selectedIndex !== index) choose(index);
                    return;
                }
            }
        }

        function renderMenu() {
            menu.innerHTML = '';
            optionNodes = [];
            var options = optionsList();

            for (var i = 0; i < options.length; i++) {
                (function (option, index) {
                    var item = document.createElement('li');
                    item.className = 'tm-select-option'
                        + (option.value === '' ? ' tm-select-option--placeholder' : '')
                        + (option.disabled ? ' is-disabled' : '');
                    item.id = menuId + '-opt-' + index;
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', option.selected ? 'true' : 'false');
                    if (option.disabled) item.setAttribute('aria-disabled', 'true');
                    item.dataset.index = String(index);

                    var text = document.createElement('span');
                    text.className = 'tm-select-option__label';
                    text.textContent = normalizeText(option.textContent);
                    item.appendChild(text);

                    item.addEventListener('mousedown', function (event) {
                        event.preventDefault();
                    });
                    item.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                        choose(index);
                    });
                    item.addEventListener('mouseenter', function () {
                        if (!option.disabled) setActive(index, false);
                    });

                    menu.appendChild(item);
                    optionNodes.push(item);
                })(options[i], i);
            }

            var start = select.selectedIndex;
            if (start < 0 || !options[start] || options[start].disabled) {
                start = findEnabled(0, 1);
            }
            activeIndex = start;
            if (activeIndex >= 0) setActive(activeIndex, false);
            else trigger.removeAttribute('aria-activedescendant');
        }

        function positionMenu() {
            var rect = trigger.getBoundingClientRect();
            var viewportWidth = window.innerWidth || document.documentElement.clientWidth || 320;
            var viewportHeight = window.innerHeight || document.documentElement.clientHeight || 480;
            var gap = 6;
            var width = Math.min(Math.max(rect.width, 200), viewportWidth - 16);
            var left = Math.min(Math.max(8, rect.left), Math.max(8, viewportWidth - width - 8));
            var below = viewportHeight - rect.bottom - gap - 8;
            var above = rect.top - gap - 8;
            var openUp = below < 170 && above > below;
            var maxHeight = Math.min(320, Math.max(120, openUp ? above : below));

            menu.style.width = Math.round(width) + 'px';
            menu.style.left = Math.round(left) + 'px';
            menu.style.maxHeight = Math.round(maxHeight) + 'px';

            if (openUp) {
                menu.style.top = 'auto';
                menu.style.bottom = Math.round(viewportHeight - rect.top + gap) + 'px';
            } else {
                menu.style.bottom = 'auto';
                menu.style.top = Math.round(rect.bottom + gap) + 'px';
            }
        }

        function onDocumentPointerDown(event) {
            if (!isOpen) return;
            if (trigger.contains(event.target) || menu.contains(event.target)) return;
            closeMenu(false);
        }

        function onViewportChange(event) {
            if (!isOpen) return;
            if (event && event.type === 'scroll' && event.target && menu.contains(event.target)) return;
            closeMenu(false);
        }

        function closeMenu(returnFocus) {
            if (!isOpen) return;
            isOpen = false;
            menu.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            trigger.removeAttribute('aria-activedescendant');
            if (currentOpen === api) currentOpen = null;
            document.removeEventListener('pointerdown', onDocumentPointerDown, true);
            window.removeEventListener('resize', onViewportChange);
            window.removeEventListener('scroll', onViewportChange, true);
            if (returnFocus && !trigger.disabled) {
                try { trigger.focus({ preventScroll: true }); } catch (error) { trigger.focus(); }
            }
        }

        function openMenu() {
            if (trigger.disabled || select.disabled) return;
            if (isOpen) {
                positionMenu();
                return;
            }
            if (!select.options || !select.options.length) return;
            if (currentOpen && currentOpen !== api) currentOpen.close();
            currentOpen = api;
            isOpen = true;
            renderMenu();
            menu.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            positionMenu();
            document.addEventListener('pointerdown', onDocumentPointerDown, true);
            window.addEventListener('resize', onViewportChange);
            window.addEventListener('scroll', onViewportChange, true);
        }

        function choose(index) {
            var option = select.options[index];
            if (!option || option.disabled) return;
            var changed = select.selectedIndex !== index || select.value !== option.value;
            select.selectedIndex = index;
            sync(true);
            closeMenu(false);
            try { trigger.focus({ preventScroll: true }); } catch (error) { trigger.focus(); }
            if (changed) {
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        function sync(force) {
            if (!select.isConnected) return;
            var key = stateKey();
            if (!force && key === lastState) return;
            lastState = key;

            var selected = selectedOption();
            var text = selected ? normalizeText(selected.textContent) : '';
            damage.textContent = text;

            var isPlaceholder = !selected || selected.value === '' || selected.disabled;
            trigger.classList.toggle('is-placeholder', isPlaceholder);
            trigger.disabled = Boolean(select.disabled);
            trigger.setAttribute('aria-disabled', select.disabled ? 'true' : 'false');

            if (select.getAttribute('aria-invalid') === 'true') {
                trigger.setAttribute('aria-invalid', 'true');
            } else {
                trigger.removeAttribute('aria-invalid');
            }
            if (select.required) trigger.setAttribute('aria-required', 'true');
            else trigger.removeAttribute('aria-required');

            if (select.disabled && isOpen) closeMenu(false);
            if (isOpen) renderMenu();
        }

        var api = {
            close: function () { closeMenu(false); }
        };

        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            if (isOpen) closeMenu(false);
            else openMenu();
        });

        trigger.addEventListener('keydown', function (event) {
            var key = event.key;
            if (key === 'ArrowDown' || key === 'ArrowUp') {
                event.preventDefault();
                if (!isOpen) {
                    openMenu();
                    return;
                }
                moveActive(key === 'ArrowDown' ? 1 : -1);
                return;
            }
            if (key === 'Enter' || key === ' ') {
                event.preventDefault();
                if (!isOpen) openMenu();
                else if (activeIndex >= 0) choose(activeIndex);
                return;
            }
            if (key === 'Home' || key === 'End') {
                if (!isOpen) return;
                event.preventDefault();
                var total = (select.options || []).length;
                var target = key === 'Home' ? findEnabled(0, 1) : findEnabled(total - 1, -1);
                if (target >= 0) setActive(target, true);
                return;
            }
            if (key === 'Escape') {
                if (isOpen) {
                    event.preventDefault();
                    closeMenu(true);
                }
                return;
            }
            if (key === 'Tab') {
                if (isOpen) closeMenu(false);
                return;
            }
            if (key && key.length === 1 && !event.ctrlKey && !event.metaKey && !event.altKey) {
                if (!isOpen) openMenu();
                selectByType(key);
            }
        });

        select.addEventListener('focus', function () {
            sync(true);
            if (document.activeElement === select && !trigger.disabled) {
                try { trigger.focus({ preventScroll: true }); } catch (error) { trigger.focus(); }
            }
        });

        select.addEventListener('change', function () {
            sync(true);
            if (isOpen) closeMenu(false);
        });

        if (select.form) {
            select.form.addEventListener('reset', function () {
                window.setTimeout(function () { sync(true); }, 0);
            });
        }

        if (label && label.tagName === 'LABEL') {
            label.addEventListener('click', function (event) {
                if (event.target && event.target.closest && event.target.closest('a,button,input,select,textarea')) return;
                event.preventDefault();
                if (trigger.disabled) return;
                try { trigger.focus({ preventScroll: true }); } catch (error) { trigger.focus(); }
                openMenu();
            });
        }

        if (typeof MutationObserver !== 'undefined') {
            var observer = new MutationObserver(function () { sync(true); });
            observer.observe(select, {
                childList: true,
                subtree: true,
                characterData: true,
                attributes: true,
                attributeFilter: ['disabled', 'aria-invalid', 'aria-required', 'class']
            });
        }

        sync(true);
        window.setInterval(function () { sync(false); }, 250);
    }

    function enhanceAll() {
        var selects = document.querySelectorAll('select.tm-input--select');
        for (var i = 0; i < selects.length; i++) enhanceSelect(selects[i]);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', enhanceAll);
    } else {
        enhanceAll();
    }

    window.addEventListener('pageshow', function () { enhanceAll(); });
})();
