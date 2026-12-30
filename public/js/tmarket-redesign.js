(() => {
    'use strict';

    const ICON_CHECK = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
    const ICON_ERROR = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5h.01"/></svg>';

    function initRedesign() {
        const root = document.querySelector('.tm-redesign');
        if (!root) return;

        // «Задать вопрос» в заказе — ссылка с переходом на поддержку.
        root.querySelectorAll('.tm-order-ask').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                if (link.href) window.location.href = link.href;
            });
        });

        // Ссылки на товар в шапке/составе заказа не должны переключать details.
        root.querySelectorAll('.tm-order-link').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                if (link.href) window.location.href = link.href;
            });
        });

        // Профиль: выпадающее меню разделов на мобильном.
        const profileMenuToggle = root.querySelector('[data-profile-menu-toggle]');
        const profileMenuDropdown = root.querySelector('#tmProfileMenuMobile');
        if (profileMenuToggle && profileMenuDropdown) {
            const closeProfileMenu = () => {
                profileMenuDropdown.hidden = true;
                profileMenuToggle.setAttribute('aria-expanded', 'false');
            };

            profileMenuToggle.addEventListener('click', (event) => {
                event.stopPropagation();
                const willOpen = profileMenuDropdown.hidden;
                profileMenuDropdown.hidden = !willOpen;
                profileMenuToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });

            document.addEventListener('click', (event) => {
                if (profileMenuDropdown.hidden) return;
                if (profileMenuDropdown.contains(event.target) || profileMenuToggle.contains(event.target)) return;
                closeProfileMenu();
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeProfileMenu();
            });

            profileMenuDropdown.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', closeProfileMenu);
            });
        }

        // Личный кабинет: вкладки переключаются внутри страницы, без перехода.
        const cabinetPanels = Array.from(root.querySelectorAll('[data-cabinet-panel]'));
        if (cabinetPanels.length) {
            const CABINET_TAB_PATHS = {
                orders: '/profile',
                notifications: '/notifications',
                cart: '/cart',
                favorites: '/favorites',
                support: '/support',
                settings: '/profile/settings',
            };
            const CABINET_TAB_TITLES = {
                orders: 'Мои заказы — T-MARKET',
                notifications: 'Уведомления — T-MARKET',
                cart: 'Корзина — T-MARKET Кыргызстан',
                favorites: 'Избранные товары — T-MARKET Кыргызстан',
                support: 'Поддержка — T-MARKET Кыргызстан',
                settings: 'Настройки профиля — T-MARKET',
            };
            const CABINET_BREADCRUMBS = {
                orders: 'Мои заказы',
                notifications: 'Уведомления',
                cart: 'Корзина',
                favorites: 'Избранное',
                support: 'Поддержка',
                settings: 'Настройки',
            };
            const normalizePath = (pathname) => {
                const value = String(pathname || '/');
                return value.length > 1 ? value.replace(/\/+$/, '') : '/';
            };
            const pathToCabinetTab = (pathname) => {
                const path = normalizePath(pathname);
                if (path === '/profile' || path === '/orders') return 'orders';
                if (path === '/notifications') return 'notifications';
                if (path === '/cart') return 'cart';
                if (path === '/favorites') return 'favorites';
                if (path === '/support') return 'support';
                if (path === '/profile/settings') return 'settings';
                return null;
            };
            const syncCabinetMenu = (tab) => {
                root.querySelectorAll('[data-cabinet-tab]').forEach((link) => {
                    const isActive = link.dataset.cabinetTab === tab;
                    link.classList.toggle('is-active', isActive);
                    if (isActive) link.setAttribute('aria-current', 'page');
                    else link.removeAttribute('aria-current');
                });
            };
            const closeOpenDialogs = () => {
                root.querySelectorAll('dialog.tm-dialog[open]').forEach((dialog) => {
                    if (typeof dialog.close === 'function') dialog.close();
                    else dialog.removeAttribute('open');
                });
            };
            const markOrderStatusNotificationsRead = () => {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch('/notifications/order-statuses/read', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }).then((response) => {
                    if (!response.ok) throw new Error('request_failed');
                    return response.json();
                }).then((counts) => {
                    document.querySelectorAll('[data-cabinet-badge="orders"]').forEach((badge) => {
                        badge.textContent = '0';
                        badge.classList.remove('active');
                        badge.hidden = true;
                    });
                    const notificationsCount = Math.max(0, Number(counts.notifications) || 0);
                    document.querySelectorAll('[data-notifications-badge], [data-cabinet-badge="notifications"]').forEach((badge) => {
                        badge.textContent = notificationsCount > 99 ? '99+' : String(notificationsCount);
                        badge.classList.toggle('active', notificationsCount > 0);
                        if (badge.hasAttribute('hidden') || badge.closest('[data-cabinet-badge]')) {
                            badge.hidden = notificationsCount === 0;
                        }
                    });
                    root.dataset.notificationsUnread = String(notificationsCount);
                }).catch(() => {});
            };
            const syncCabinetHeadings = (activePanel) => {
                cabinetPanels.forEach((item) => {
                    const heading = item.querySelector('.tm-page-head .tm-display');
                    if (!heading) return;
                    const desiredTag = item === activePanel ? 'h1' : 'h2';
                    if (heading.tagName.toLowerCase() === desiredTag) return;
                    const replacement = document.createElement(desiredTag);
                    replacement.className = heading.className;
                    replacement.innerHTML = heading.innerHTML;
                    heading.replaceWith(replacement);
                });
            };
            const activateCabinetTab = (tab, options = {}) => {
                const panel = cabinetPanels.find((item) => item.dataset.cabinetPanel === tab);
                if (!panel) return false;
                const targetPath = CABINET_TAB_PATHS[tab] || CABINET_TAB_PATHS.orders;

                // Filters, pagination and conversation URLs are server-rendered state.
                // Switching from such a URL should load the clean target tab instead
                // of keeping stale hidden panels under a new address.
                if (options.push !== false && window.location.search !== '') {
                    window.location.href = targetPath;
                    return true;
                }

                if (window.tmCabinetDirty) {
                    window.location.href = targetPath;
                    return true;
                }

                closeOpenDialogs();
                cabinetPanels.forEach((item) => {
                    item.hidden = item !== panel;
                });
                syncCabinetHeadings(panel);
                panel.querySelectorAll('.tm-reveal').forEach((reveal) => reveal.classList.add('is-visible'));
                syncCabinetMenu(tab);
                root.dataset.currentTab = tab;
                if (tab === 'orders') markOrderStatusNotificationsRead();

                document.dispatchEvent(new CustomEvent('tm:cabinet-tab-activated', {
                    detail: { tab, panel }
                }));

                if (profileMenuDropdown) {
                    profileMenuDropdown.hidden = true;
                    profileMenuToggle?.setAttribute('aria-expanded', 'false');
                }

                const crumb = document.querySelector('.breadcrumbs .crumb.active');
                if (crumb) crumb.textContent = CABINET_BREADCRUMBS[tab] || '';
                if (CABINET_TAB_TITLES[tab]) document.title = CABINET_TAB_TITLES[tab];
                const canonical = document.querySelector('link[rel="canonical"]');
                if (canonical) canonical.setAttribute('href', window.location.origin + targetPath);

                if (options.push !== false) {
                    window.history.pushState({ cabinetTab: tab }, '', targetPath);
                }
                if (options.scroll !== false) {
                    const smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    window.scrollTo({ top: 0, behavior: smooth ? 'smooth' : 'auto' });
                }
                return true;
            };

            root.querySelectorAll('[data-cabinet-tab]').forEach((link) => {
                link.addEventListener('click', (event) => {
                    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
                    const tab = link.dataset.cabinetTab;
                    if (!tab) return;
                    event.preventDefault();
                    activateCabinetTab(tab, { push: true });
                });
            });

            // Внутренние ссылки на разделы кабинета (без query/hash) тоже
            // открываем во вкладке без перезагрузки. Ссылки в модалках и
            // контекстные ссылки (?order_id=… / #order-…) идут обычным переходом.
            root.addEventListener('click', (event) => {
                if (event.defaultPrevented) return;
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
                const link = event.target.closest('a[href]');
                if (!link || !root.contains(link)) return;
                if (link.hasAttribute('data-cabinet-tab')) return;
                if (link.closest('dialog')) return;
                if (link.target === '_blank' || link.hasAttribute('download')) return;
                let url;
                try {
                    url = new URL(link.href, window.location.href);
                } catch (error) {
                    return;
                }
                if (url.origin !== window.location.origin || url.search || url.hash) return;
                const tab = pathToCabinetTab(url.pathname);
                if (!tab) return;
                event.preventDefault();
                activateCabinetTab(tab, { push: true });
            });

            window.addEventListener('popstate', () => {
                if (window.location.search !== '') {
                    window.location.reload();
                    return;
                }
                const tab = pathToCabinetTab(window.location.pathname);
                if (tab) activateCabinetTab(tab, { push: false, scroll: false });
            });
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function money(amount) {
            const value = Number.isFinite(Number(amount)) ? Number(amount) : 0;
            return `${new Intl.NumberFormat('ru-RU').format(value).replace(/\u00A0/g, ' ')} KGS`;
        }

        function formatKgPhone(value) {
            let digits = String(value || '').replace(/\D/g, '');
            if (digits.startsWith('996')) digits = digits.slice(3);
            digits = digits.slice(0, 9);

            let output = '+996';
            if (digits.length > 0) output += ` (${digits.slice(0, 3)}`;
            if (digits.length >= 3) output += ')';
            if (digits.length > 3) output += ` ${digits.slice(3, 5)}`;
            if (digits.length > 5) output += `-${digits.slice(5, 7)}`;
            if (digits.length > 7) output += `-${digits.slice(7, 9)}`;
            return output;
        }

        async function readJsonResponse(response) {
            let data = null;
            try {
                data = await response.json();
            } catch (error) {
                data = null;
            }
            return { ok: response.ok, status: response.status, data: data || {} };
        }

        function serverErrorMessage(data, fallback) {
            if (!data) return fallback;
            if (data.error === 'this_phone_is_already_registered') {
                return 'Этот номер уже привязан к другому аккаунту.';
            }
            if (data.error === 'incorrect_phone') {
                return 'Введите номер полностью: +996 и 9 цифр.';
            }
            if (data.errors && typeof data.errors === 'object') {
                const firstError = Object.values(data.errors)[0];
                if (Array.isArray(firstError) && firstError.length > 0) {
                    return String(firstError[0]);
                }
            }
            if (typeof data.message === 'string' && data.message.trim() !== '') {
                return data.message;
            }
            return fallback;
        }

        function friendlyErrorMessage(error, fallback) {
            const message = error && typeof error.message === 'string' ? error.message.trim() : '';
            if (!message || /failed to fetch|networkerror|load failed|network request failed/i.test(message)) {
                return fallback;
            }
            return message;
        }

        /* Reveal on scroll — visible by default without JS */
        const reveals = Array.from(root.querySelectorAll('.tm-reveal'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!reduceMotion && 'IntersectionObserver' in window) {
            root.classList.add('tm-anim-ready');
            reveals.forEach((el, index) => {
                el.style.setProperty('--tm-delay', `${Math.min(index, 6) * 55}ms`);
            });

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

            reveals.forEach((el) => observer.observe(el));
        } else {
            reveals.forEach((el) => el.classList.add('is-visible'));
        }

        /* Toasts */
        let toastStack = root.querySelector('.tm-toast-stack');
        if (!toastStack) {
            toastStack = document.createElement('div');
            toastStack.className = 'tm-toast-stack';
            toastStack.setAttribute('aria-live', 'polite');
            root.appendChild(toastStack);
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'tm-toast';
            toast.setAttribute('role', 'status');
            toast.innerHTML = ICON_CHECK;
            const text = document.createElement('span');
            text.textContent = message;
            toast.appendChild(text);
            toastStack.appendChild(toast);
            window.setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(6px)';
                window.setTimeout(() => toast.remove(), 260);
            }, 3200);
        }

        /* Native dialogs */
        const dialogs = Array.from(root.querySelectorAll('dialog.tm-dialog'));

        dialogs.forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });

            dialog.querySelectorAll('[data-dialog-close]').forEach((button) => {
                button.addEventListener('click', () => dialog.close());
            });
        });

        root.querySelectorAll('[data-dialog-open]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const dialog = root.querySelector(`#${trigger.dataset.dialogOpen}`);
                if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
            });
        });

        /* ==================================================================
           Profile · edit sheet (real endpoints)
           ================================================================== */
        function readProfileValue(key) {
            const el = root.querySelector(`[data-profile-value="${key}"]`);
            return el ? el.textContent.trim() : '';
        }

        const profileData = {
            name: root.dataset.profileName ?? readProfileValue('name'),
            phone: readProfileValue('phone'),
            region: readProfileValue('region'),
            district: readProfileValue('district'),
            address: readProfileValue('address'),
        };

        const editDialog = root.querySelector('#tmEditDialog');
        const editForm = root.querySelector('#tmEditForm');
        const editTitle = root.querySelector('#tmEditTitle');
        const editStandard = root.querySelector('#tmEditStandard');
        const editRegionWrap = root.querySelector('#tmEditRegion');
        const editLabel = root.querySelector('#tmEditLabel');
        const editInput = root.querySelector('#tmEditInput');
        const editHint = root.querySelector('#tmEditHint');
        const editError = root.querySelector('#tmEditError');
        const editSubmit = root.querySelector('#tmEditSubmit');
        const editSubmitLabel = root.querySelector('#tmEditSubmitLabel');
        const regionSelect = root.querySelector('#tmEditRegionSelect');
        const districtSelect = root.querySelector('#tmEditDistrictSelect');

        let activeEditField = null;
        let activeEditLoading = false;
        let editRequestId = 0;
        let districtLoadSeq = 0;

        function setFieldError(fieldEl, errorEl, message) {
            if (!fieldEl || !errorEl) return;
            const hasError = Boolean(message);
            fieldEl.classList.toggle('has-error', hasError);
            errorEl.hidden = !hasError;
            if (hasError) {
                errorEl.innerHTML = `${ICON_ERROR}<span></span>`;
                errorEl.querySelector('span').textContent = message;
            } else {
                errorEl.textContent = '';
            }
        }

        function updateProfileDom() {
            root.querySelectorAll('[data-profile-value]').forEach((el) => {
                const key = el.dataset.profileValue;
                if (key in profileData && profileData[key]) {
                    el.textContent = profileData[key];
                }
            });

            if (profileData.name) {
                const avatar = root.querySelector('.tm-avatar');
                if (avatar) {
                    avatar.textContent = profileData.name.trim().charAt(0).toUpperCase() || 'T';
                }
            }
        }

        function setEditLoading(loading) {
            activeEditLoading = loading;
            if (editSubmit) {
                editSubmit.classList.toggle('is-loading', loading);
                editSubmit.disabled = loading;
            }
            if (editSubmitLabel) {
                editSubmitLabel.textContent = loading ? 'Сохраняем…' : 'Сохранить';
            }
            if (editInput) editInput.disabled = loading;
            if (regionSelect) regionSelect.disabled = loading;
            if (districtSelect) {
                districtSelect.disabled = loading || districtSelect.dataset.loading === '1';
            }
        }

        function populateDistrictsFromResponse(list, selectedDistrictId) {
            if (!districtSelect) return;
            districtSelect.innerHTML = '';
            const districts = Array.isArray(list) ? list : [];

            if (districts.length === 0) {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = 'В этой области нет районов';
                districtSelect.appendChild(option);
                return;
            }

            districts.forEach((district) => {
                const option = document.createElement('option');
                option.value = district.id;
                option.textContent = district.name || '';
                if (district.prise_delivery !== undefined && district.prise_delivery !== null) {
                    option.dataset.price = district.prise_delivery;
                }
                if (selectedDistrictId && String(selectedDistrictId) === String(district.id)) {
                    option.selected = true;
                }
                districtSelect.appendChild(option);
            });

            if (!selectedDistrictId) {
                districtSelect.selectedIndex = 0;
            }
        }

        async function loadDistricts(regionId, selectedDistrictId) {
            if (!districtSelect) return;
            const seq = ++districtLoadSeq;

            if (!regionId) {
                districtSelect.innerHTML = '<option value="">Сначала выберите область</option>';
                districtSelect.disabled = false;
                districtSelect.dataset.loading = '0';
                return;
            }

            districtSelect.dataset.loading = '1';
            districtSelect.disabled = true;
            districtSelect.innerHTML = '<option value="">Загрузка районов…</option>';

            try {
                const response = await fetch(`/registration/getDistricts?region_id=${encodeURIComponent(regionId)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                const result = await readJsonResponse(response);
                if (seq !== districtLoadSeq) return;
                if (!result.ok || !Array.isArray(result.data)) {
                    throw new Error('districts_failed');
                }
                populateDistrictsFromResponse(result.data, selectedDistrictId);
            } catch (error) {
                if (seq !== districtLoadSeq) return;
                districtSelect.innerHTML = '<option value="">Не удалось загрузить районы</option>';
                setFieldError(editRegionWrap, editError, 'Не удалось загрузить районы. Проверьте соединение и попробуйте ещё раз.');
            } finally {
                if (seq === districtLoadSeq) {
                    districtSelect.dataset.loading = '0';
                    districtSelect.disabled = activeEditLoading;
                }
            }
        }

        function resetEditDialog() {
            if (!editForm) return;
            editRequestId += 1;
            districtLoadSeq += 1;
            activeEditLoading = false;
            activeEditField = null;
            setFieldError(editStandard, editError, '');
            setFieldError(editRegionWrap, editError, '');
            if (editSubmit) {
                editSubmit.classList.remove('is-loading');
                editSubmit.disabled = false;
            }
            if (editSubmitLabel) editSubmitLabel.textContent = 'Сохранить';
            if (editInput) editInput.disabled = false;
            if (regionSelect) regionSelect.disabled = false;
            if (districtSelect) {
                districtSelect.disabled = false;
                districtSelect.dataset.loading = '0';
            }
        }

        function openEditDialog(field) {
            if (!editDialog || !editForm || !editInput) return;
            resetEditDialog();
            activeEditField = field;

            if (field === 'region' || field === 'district') {
                editTitle.textContent = 'Область и район доставки';
                editStandard.hidden = true;
                if (editRegionWrap) editRegionWrap.hidden = false;

                const currentRegion = regionSelect?.dataset.currentRegion || '';
                if (regionSelect) {
                    regionSelect.value = currentRegion;
                    if (!regionSelect.value && regionSelect.options.length > 1) {
                        regionSelect.selectedIndex = 1;
                    }
                }
                loadDistricts(regionSelect?.value || '', districtSelect?.dataset.currentDistrict || '');
            } else if (field === 'name') {
                editTitle.textContent = 'Имя';
                editLabel.textContent = 'Как к вам обращаться';
                editHint.textContent = 'Имя отображается в личном кабинете и используется при обращении.';
                editInput.type = 'text';
                editInput.inputMode = 'text';
                editInput.placeholder = 'Например, Азамат';
                editInput.value = profileData.name;
                editStandard.hidden = false;
                if (editRegionWrap) editRegionWrap.hidden = true;
            } else if (field === 'phone') {
                editTitle.textContent = 'Номер телефона';
                editLabel.textContent = 'Контактный номер';
                editHint.textContent = 'На этот номер менеджер свяжется с вами по заказу.';
                editInput.type = 'tel';
                editInput.inputMode = 'tel';
                editInput.placeholder = '+996 (777) 12-34-56';
                editInput.value = profileData.phone;
                editStandard.hidden = false;
                if (editRegionWrap) editRegionWrap.hidden = true;
            } else {
                editTitle.textContent = 'Адрес доставки';
                editLabel.textContent = 'Улица, дом, квартира';
                editHint.textContent = 'Укажите улицу, дом и квартиру — адрес попадёт в оформление заказа.';
                editInput.type = 'text';
                editInput.inputMode = 'text';
                editInput.placeholder = 'ул. Чуй 100, кв. 12';
                editInput.value = profileData.address;
                editStandard.hidden = false;
                if (editRegionWrap) editRegionWrap.hidden = true;
            }

            editDialog.showModal();
            window.requestAnimationFrame(() => {
                if (field === 'address' || field === 'phone' || field === 'name') {
                    editInput.focus();
                    const end = editInput.value.length;
                    editInput.setSelectionRange(end, end);
                } else if (regionSelect) {
                    regionSelect.focus();
                }
            });
        }

        root.querySelectorAll('[data-edit-field]').forEach((button) => {
            button.addEventListener('click', () => openEditDialog(button.dataset.editField));
        });

        editInput?.addEventListener('input', () => {
            if (activeEditField === 'phone') {
                editInput.value = formatKgPhone(editInput.value);
            }
            setFieldError(editStandard, editError, '');
        });

        regionSelect?.addEventListener('change', () => {
            setFieldError(editRegionWrap, editError, '');
            loadDistricts(regionSelect.value, '');
        });

        districtSelect?.addEventListener('change', () => {
            setFieldError(editRegionWrap, editError, '');
        });

        editForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!activeEditField || activeEditLoading) return;

            const field = activeEditField;
            let errorMessage = '';
            let nextValue = '';

            if (field === 'name') {
                nextValue = editInput.value.trim();
                if (nextValue.length < 2) {
                    errorMessage = 'Укажите имя (минимум 2 символа).';
                } else if (nextValue.length > 120) {
                    errorMessage = 'Имя не должно превышать 120 символов.';
                }
            } else if (field === 'phone') {
                const digits = editInput.value.replace(/\D/g, '').replace(/^996/, '');
                if (digits.length < 9) {
                    errorMessage = 'Введите номер полностью: +996 и 9 цифр.';
                } else {
                    nextValue = formatKgPhone(digits);
                }
            } else if (field === 'address') {
                nextValue = editInput.value.trim();
                if (nextValue.length < 5) {
                    errorMessage = 'Укажите улицу, дом и квартиру.';
                }
            } else {
                if (!regionSelect?.value) {
                    errorMessage = 'Выберите область.';
                } else if (!districtSelect?.value) {
                    errorMessage = 'Выберите район доставки.';
                }
            }

            if (errorMessage) {
                const fieldWrap = (field === 'region' || field === 'district') ? editRegionWrap : editStandard;
                setFieldError(fieldWrap, editError, errorMessage);
                if (field === 'phone' || field === 'address') editInput.focus();
                return;
            }

            const requestId = ++editRequestId;
            setEditLoading(true);
            setFieldError(field === 'region' || field === 'district' ? editRegionWrap : editStandard, editError, '');

            if (field === 'region' || field === 'district') {
                const regionId = regionSelect.value;
                const districtId = districtSelect.value;
                const regionName = regionSelect.selectedOptions[0]?.textContent.trim() || '';
                const districtName = districtSelect.selectedOptions[0]?.textContent.trim() || '';

                fetch('/user/updateUserRegions', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        region_id: Number(regionId),
                        district_id: Number(districtId),
                    }),
                })
                    .then(async (response) => {
                        const result = await readJsonResponse(response);
                        if (!result.ok || !result.data.success) {
                            throw new Error(serverErrorMessage(result.data, 'Не удалось сохранить область и район. Попробуйте ещё раз.'));
                        }
                        return result;
                    })
                    .then(() => {
                        if (requestId !== editRequestId) return;
                        profileData.region = regionName;
                        profileData.district = districtName;
                        if (regionSelect) regionSelect.dataset.currentRegion = regionId;
                        if (districtSelect) districtSelect.dataset.currentDistrict = districtId;
                        updateProfileDom();
                        window.tmCabinetDirty = true;
                        editDialog.close();
                        showToast('Область и район доставки обновлены');
                    })
                    .catch((error) => {
                        if (requestId !== editRequestId) return;
                        setEditLoading(false);
                        setFieldError(editRegionWrap, editError, friendlyErrorMessage(error, 'Не удалось сохранить изменения. Попробуйте ещё раз.'));
                    });
                return;
            }

            fetch('/user/updateUserData', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    action: field,
                    newData: nextValue,
                }),
            })
                .then(async (response) => {
                    const result = await readJsonResponse(response);
                    if (!result.ok || !result.data.success) {
                        throw new Error(serverErrorMessage(result.data, 'Не удалось сохранить изменения. Попробуйте ещё раз.'));
                    }
                    return result;
                })
                .then(() => {
                    if (requestId !== editRequestId) return;
                    profileData[field] = nextValue;
                    updateProfileDom();
                    window.tmCabinetDirty = true;
                    editDialog.close();
                    const toastMessages = {
                        name: 'Имя обновлено',
                        phone: 'Номер телефона обновлён',
                        address: 'Адрес доставки обновлён',
                    };
                    showToast(toastMessages[field] || 'Изменения сохранены');
                })
                .catch((error) => {
                    if (requestId !== editRequestId) return;
                    setEditLoading(false);
                    setFieldError(editStandard, editError, friendlyErrorMessage(error, 'Не удалось сохранить изменения. Попробуйте ещё раз.'));
                    editInput?.focus();
                });
        });

        editDialog?.addEventListener('close', resetEditDialog);

        /* ==================================================================
           Orders · deep links
           ================================================================== */
        function openOrderFromHash() {
            const match = /^#order-(\d+)$/.exec(window.location.hash || '');
            if (!match) return;

            const target = document.getElementById(`order-${match[1]}`);
            if (!target || !target.classList.contains('tm-order-detail')) return;

            target.hidden = false;
            target.open = true;
            requestAnimationFrame(() => {
                target.scrollIntoView({
                    behavior: reduceMotion ? 'auto' : 'smooth',
                    block: 'start',
                });
            });
        }

        if (root.querySelector('.tm-page-orders')) {
            openOrderFromHash();
            window.addEventListener('hashchange', openOrderFromHash);
        }

        /* ==================================================================
           Orders · M9: repeat order, cancel order, status refresh
           ================================================================== */
        const tOrder = (text) => (typeof window.tmT === 'function' ? window.tmT(text) : text);
        const ORDER_TOAST_KEY = 'tmOrderToast';
        const ORDER_OPEN_KEY = 'tmOrderOpen';

        try {
            const pendingOrderToast = window.sessionStorage.getItem(ORDER_TOAST_KEY);
            if (pendingOrderToast) {
                window.sessionStorage.removeItem(ORDER_TOAST_KEY);
                showToast(tOrder(pendingOrderToast));
            }
            const pendingOrderOpen = window.sessionStorage.getItem(ORDER_OPEN_KEY);
            if (pendingOrderOpen) {
                window.sessionStorage.removeItem(ORDER_OPEN_KEY);
                const pendingTarget = document.getElementById(`order-${pendingOrderOpen}`);
                if (pendingTarget && pendingTarget.tagName === 'DETAILS') {
                    pendingTarget.open = true;
                }
            }
        } catch (error) {
        }

        const cancelDialog = root.querySelector('#tmCancelOrderDialog');
        const cancelSubtitle = cancelDialog?.querySelector('[data-cancel-order-subtitle]');
        const cancelError = cancelDialog?.querySelector('[data-cancel-order-error]');
        const cancelErrorText = cancelDialog?.querySelector('[data-cancel-order-error-text]');
        const cancelConfirm = root.querySelector('#tmCancelOrderConfirm');
        const cancelConfirmLabel = cancelDialog?.querySelector('[data-cancel-order-label]');
        let cancelOrderId = 0;
        let cancelInProgress = false;

        function setCancelError(message) {
            if (!cancelError || !cancelErrorText) return;
            const hasError = Boolean(message);
            cancelError.hidden = !hasError;
            cancelErrorText.textContent = hasError ? message : '';
        }

        function setCancelLoading(loading) {
            cancelInProgress = loading;
            if (!cancelConfirm) return;
            cancelConfirm.classList.toggle('is-loading', loading);
            cancelConfirm.disabled = loading;
            cancelConfirm.setAttribute('aria-busy', loading ? 'true' : 'false');
            if (cancelConfirmLabel) {
                if (!cancelConfirm.dataset.defaultLabel) {
                    cancelConfirm.dataset.defaultLabel = cancelConfirmLabel.textContent;
                }
                cancelConfirmLabel.textContent = loading
                    ? (cancelConfirm.dataset.loadingLabel || tOrder('Отменяем…'))
                    : cancelConfirm.dataset.defaultLabel;
            }
        }

        root.querySelectorAll('[data-order-cancel]').forEach((button) => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                cancelOrderId = Number(button.dataset.orderId || 0);
                if (!cancelOrderId) return;
                setCancelError('');
                setCancelLoading(false);
                if (cancelSubtitle) {
                    cancelSubtitle.textContent = `${tOrder('Заказ №')} ${cancelOrderId}`;
                }
                if (cancelDialog && typeof cancelDialog.showModal === 'function') {
                    cancelDialog.showModal();
                    cancelConfirm?.focus();
                }
            });
        });

        cancelDialog?.addEventListener('close', () => {
            cancelInProgress = false;
            setCancelLoading(false);
            setCancelError('');
        });

        cancelConfirm?.addEventListener('click', () => {
            if (cancelInProgress || !cancelOrderId) return;
            setCancelError('');
            setCancelLoading(true);

            fetch('/orders/cancel', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ order_id: cancelOrderId }),
            })
                .then(async (response) => {
                    const result = await readJsonResponse(response);
                    if (!result.ok || !result.data.ok) {
                        const requestError = new Error(serverErrorMessage(result.data, 'Не удалось отменить заказ. Попробуйте ещё раз.'));
                        requestError.data = result.data;
                        throw requestError;
                    }
                    return result.data;
                })
                .then(() => {
                    const cancelledId = cancelOrderId;
                    try {
                        window.sessionStorage.setItem(ORDER_TOAST_KEY, 'Заказ отменён');
                        window.sessionStorage.setItem(ORDER_OPEN_KEY, String(cancelledId));
                    } catch (error) {
                    }
                    cancelDialog?.close();
                    window.location.hash = `order-${cancelledId}`;
                    window.location.reload();
                })
                .catch((error) => {
                    setCancelLoading(false);
                    const message = friendlyErrorMessage(error, 'Не удалось отменить заказ. Попробуйте ещё раз.');
                    setCancelError(tOrder(message));
                    if (cancelError && !cancelError.hidden) {
                        cancelError.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest' });
                    }
                });
        });

        const repeatDialog = root.querySelector('#tmOrderRepeatDialog');
        const repeatMessage = repeatDialog?.querySelector('[data-repeat-order-message]');
        const repeatList = repeatDialog?.querySelector('[data-repeat-order-list]');
        const repeatCartLink = repeatDialog?.querySelector('[data-repeat-order-cart-link]');

        function setRepeatLoading(button, loading) {
            button.classList.toggle('is-loading', loading);
            button.disabled = loading;
            button.setAttribute('aria-busy', loading ? 'true' : 'false');
            const label = button.querySelector('[data-order-action-label]');
            if (label) {
                if (!button.dataset.defaultLabel) {
                    button.dataset.defaultLabel = label.textContent;
                }
                label.textContent = loading
                    ? (button.dataset.loadingLabel || tOrder('Добавляем…'))
                    : button.dataset.defaultLabel;
            }
        }

        function openRepeatResult(message, rows, showCartLink) {
            if (!repeatMessage) return;
            repeatMessage.textContent = message;
            if (repeatList) {
                repeatList.innerHTML = '';
                rows.forEach((row) => {
                    const item = document.createElement('li');
                    item.textContent = row;
                    repeatList.appendChild(item);
                });
                repeatList.hidden = rows.length === 0;
            }
            if (repeatCartLink) repeatCartLink.hidden = !showCartLink;
            if (repeatDialog && typeof repeatDialog.showModal === 'function') {
                repeatDialog.showModal();
            }
        }

        function updateCartBadges(totalCount) {
            const count = Math.max(0, Number(totalCount) || 0);
            const headerBadge = document.getElementById('basket-count');
            if (headerBadge) {
                headerBadge.textContent = String(count);
                headerBadge.classList.toggle('active', count > 0);
            }
            root.querySelectorAll('[data-cabinet-badge="cart"]').forEach((badge) => {
                badge.textContent = String(count);
                badge.hidden = count <= 0;
            });
        }

        root.querySelectorAll('[data-order-repeat]').forEach((button) => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                if (button.classList.contains('is-loading')) return;
                const orderId = Number(button.dataset.orderId || 0);
                if (!orderId) return;
                setRepeatLoading(button, true);

                fetch('/orders/repeat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ order_id: orderId }),
                })
                    .then(async (response) => {
                        const result = await readJsonResponse(response);
                        if (!result.ok || !result.data.ok) {
                            const requestError = new Error(serverErrorMessage(result.data, 'Не удалось повторить заказ. Попробуйте ещё раз.'));
                            requestError.data = result.data;
                            throw requestError;
                        }
                        return result.data;
                    })
                    .then((data) => {
                        setRepeatLoading(button, false);
                        if (typeof data.cart_quantity !== 'undefined') {
                            updateCartBadges(data.cart_quantity);
                        }

                        const added = Number(data.added_positions || 0);
                        const skipped = Array.isArray(data.skipped) ? data.skipped : [];
                        const partial = Array.isArray(data.partial) ? data.partial : [];
                        const rows = [];

                        partial.forEach((entry) => {
                            rows.push(`${entry.name}: ${tOrder('добавлено')} ${entry.added} ${tOrder('из')} ${entry.requested} ${tOrder('шт.')} (${tOrder('в наличии')} ${entry.available} ${tOrder('шт.')})`);
                        });
                        skipped.forEach((entry) => {
                            const name = entry.name || `${tOrder('Товар')} #${entry.product_id || ''}`;
                            const reason = entry.reason === 'out_of_stock' || entry.reason === 'unavailable'
                                ? tOrder('Нет в наличии')
                                : tOrder('В корзине уже максимум');
                            rows.push(`${name}: ${reason}`);
                        });

                        let message;
                        if (added > 0 && rows.length === 0) {
                            message = tOrder('Товары из заказа добавлены в корзину');
                        } else if (added > 0) {
                            message = tOrder('В корзину добавлена часть товаров');
                        } else {
                            message = tOrder('Товары из заказа сейчас недоступны');
                        }

                        openRepeatResult(message, rows, added > 0);
                    })
                    .catch((error) => {
                        setRepeatLoading(button, false);
                        const message = friendlyErrorMessage(error, 'Не удалось повторить заказ. Попробуйте ещё раз.');
                        openRepeatResult(tOrder(message), [], false);
                    });
            });
        });

        /* ==================================================================
           Checkout · quantity + summary + real submit
           ================================================================== */
        const checkoutGrid = root.querySelector('.tm-checkout-grid');
        const qtyRoot = root.querySelector('[data-qty]');
        const summaryGoods = root.querySelector('[data-summary-goods]');
        const summaryTotal = root.querySelector('[data-summary-total]');
        const summaryQty = root.querySelectorAll('[data-summary-qty]');
        const mobileTotal = root.querySelector('[data-mobile-total]');
        const unitPriceEl = checkoutGrid;
        const deliveryCost = Number(checkoutGrid?.dataset.deliveryCost || 0);

        let currentQuantity = 1;
        let stockWarning = null;

        if (qtyRoot && unitPriceEl) {
            const unitPrice = Number(unitPriceEl.dataset.unitPrice || 0);
            const minus = qtyRoot.querySelector('[data-qty-dec]');
            const plus = qtyRoot.querySelector('[data-qty-inc]');
            const output = qtyRoot.querySelector('[data-qty-value]');
            const itemPrice = root.querySelector('[data-item-price]');
            let quantity = Math.max(1, Number(output?.textContent || 1));
            const maxStockAttr = parseInt(checkoutGrid?.dataset.maxStock ?? '', 10);
            const stockLimit = Number.isFinite(maxStockAttr) ? Math.max(0, maxStockAttr) : 99;
            const MAX_QTY = Math.max(1, Math.min(99, stockLimit > 0 ? stockLimit : 1));

            if (stockLimit <= 0) {
                stockWarning = 'Этого товара нет в наличии.';
            } else if (quantity > MAX_QTY) {
                stockWarning = `В наличии только ${MAX_QTY} шт. Количество уменьшено до ${MAX_QTY}.`;
                quantity = MAX_QTY;
            }

            const syncQty = () => {
                quantity = Math.min(MAX_QTY, Math.max(1, quantity));
                currentQuantity = quantity;
                if (output) output.textContent = String(quantity);
                if (minus) minus.disabled = quantity <= 1;
                if (plus) plus.disabled = quantity >= MAX_QTY;

                const goodsTotal = unitPrice * quantity;
                const total = goodsTotal + deliveryCost;

                if (itemPrice) itemPrice.textContent = money(goodsTotal);
                if (summaryGoods) summaryGoods.textContent = money(goodsTotal);
                if (summaryTotal) summaryTotal.textContent = money(total);
                if (mobileTotal) mobileTotal.textContent = money(total);
                summaryQty.forEach((el) => {
                    el.textContent = `${quantity} шт.`;
                });
            };

            minus?.addEventListener('click', () => {
                quantity -= 1;
                syncQty();
            });

            plus?.addEventListener('click', () => {
                quantity += 1;
                syncQty();
            });

            syncQty();
        }

        const confirmDialog = root.querySelector('#tmSuccessDialog');
        const orderError = root.querySelector('#tmOrderError');
        const confirmButtons = Array.from(root.querySelectorAll('[data-confirm-order]'));
        let orderSubmitInProgress = false;

        let orderProperties = {};
        try {
            orderProperties = JSON.parse(checkoutGrid?.dataset.orderProperties || '{}') || {};
        } catch (error) {
            orderProperties = {};
        }

        function setOrderLoading(loading) {
            confirmButtons.forEach((button) => {
                button.classList.toggle('is-loading', loading);
                button.disabled = loading;
                button.setAttribute('aria-busy', loading ? 'true' : 'false');
                const label = button.querySelector('.tm-btn__label');
                if (label) {
                    if (!button.dataset.defaultLabel) button.dataset.defaultLabel = label.textContent;
                    label.textContent = loading ? (button.dataset.loadingLabel || 'Отправляем заказ…') : button.dataset.defaultLabel;
                }
            });
        }

        function showOrderError(message) {
            if (!orderError) return;
            const textEl = orderError.querySelector('span');
            if (textEl && message) textEl.textContent = message;
            orderError.hidden = false;
            orderError.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
        }

        if (stockWarning) showOrderError(stockWarning);

        confirmButtons.forEach((button) => {
            button.addEventListener('click', () => {
                if (orderSubmitInProgress || button.classList.contains('is-loading')) return;

                const productId = Number(checkoutGrid?.dataset.productId || 0);
                if (!productId) {
                    showOrderError('Не удалось определить товар. Обновите страницу и попробуйте ещё раз.');
                    return;
                }

                if (orderError) orderError.hidden = true;
                orderSubmitInProgress = true;
                setOrderLoading(true);

                fetch('/product/confirmOrder', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: currentQuantity,
                        properties: orderProperties,
                    }),
                })
                    .then(async (response) => {
                        const result = await readJsonResponse(response);
                        if (!result.ok || result.data.success === undefined) {
                            throw new Error(serverErrorMessage(result.data, 'Не удалось отправить заказ. Проверьте соединение и попробуйте ещё раз.'));
                        }
                        return result;
                    })
                    .then(() => {
                        orderSubmitInProgress = false;
                        setOrderLoading(false);

                        if (summaryTotal) {
                            const totalEl = root.querySelector('[data-success-total]');
                            if (totalEl) totalEl.textContent = summaryTotal.textContent;
                        }
                        const qtyEl = root.querySelector('[data-success-qty]');
                        if (qtyEl) qtyEl.textContent = `${currentQuantity} шт.`;

                        if (confirmDialog && typeof confirmDialog.showModal === 'function') {
                            confirmDialog.showModal();
                        } else {
                            showToast('Заказ оформлен');
                        }
                    })
                    .catch((error) => {
                        orderSubmitInProgress = false;
                        setOrderLoading(false);
                        showOrderError(friendlyErrorMessage(error, 'Не удалось отправить заказ. Проверьте соединение и попробуйте ещё раз.'));
                    });
            });
        });
        /* ==================================================================
           Profile: change password
           ================================================================== */
        const passwordDialog = root.querySelector('#tmPasswordDialog');
        const passwordForm = root.querySelector('#tmPasswordForm');
        if (passwordForm) {
            const submitButton = passwordForm.querySelector('#tmPasswordSubmit');
            const submitLabel = passwordForm.querySelector('#tmPasswordSubmitLabel');
            const formError = passwordForm.querySelector('#tmPasswordError');
            const formErrorText = passwordForm.querySelector('#tmPasswordErrorText');

            const setPasswordFieldError = (name, message) => {
                const field = passwordForm.querySelector(`[data-field="${name}"]`);
                if (!field) return;
                field.classList.toggle('has-error', Boolean(message));
                const errorEl = field.querySelector('.tm-field-error');
                if (!errorEl) return;
                errorEl.hidden = !message;
                errorEl.textContent = message || '';
            };

            const clearPasswordErrors = () => {
                ['current_password', 'password', 'password_confirmation'].forEach((name) => setPasswordFieldError(name, ''));
                if (formError) formError.hidden = true;
                if (formErrorText) formErrorText.textContent = '';
            };

            const setPasswordLoading = (loading) => {
                if (!submitButton) return;
                submitButton.disabled = loading;
                submitButton.classList.toggle('is-loading', loading);
                submitButton.setAttribute('aria-busy', loading ? 'true' : 'false');
                if (submitLabel) {
                    if (!submitButton.dataset.defaultLabel) {
                        submitButton.dataset.defaultLabel = submitLabel.textContent || 'Изменить пароль';
                    }
                    submitLabel.textContent = loading ? 'Сохраняем…' : submitButton.dataset.defaultLabel;
                }
            };

            passwordForm.querySelectorAll('input').forEach((input) => {
                input.addEventListener('input', () => {
                    setPasswordFieldError(input.name, '');
                    if (formError) formError.hidden = true;
                });
            });

            passwordDialog?.querySelectorAll('[data-password-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const wrap = button.closest('.tm-input-wrap');
                    const input = wrap ? wrap.querySelector('input') : null;
                    if (!input) return;
                    const willShow = input.type === 'password';
                    input.type = willShow ? 'text' : 'password';
                    button.setAttribute('aria-pressed', willShow ? 'true' : 'false');
                    button.setAttribute('aria-label', willShow ? 'Скрыть пароль' : 'Показать пароль');
                    input.focus({ preventScroll: true });
                });
            });

            passwordDialog?.addEventListener('close', () => {
                passwordForm.reset();
                clearPasswordErrors();
                passwordForm.querySelectorAll('input').forEach((input) => {
                    if (input.type === 'text' && input.classList.contains('tm-input--password')) {
                        input.type = 'password';
                    }
                });
                passwordDialog.querySelectorAll('[data-password-toggle]').forEach((button) => {
                    button.setAttribute('aria-pressed', 'false');
                    button.setAttribute('aria-label', 'Показать пароль');
                });
                setPasswordLoading(false);
            });

            passwordForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                clearPasswordErrors();

                const current = passwordForm.querySelector('[name="current_password"]')?.value || '';
                const next = passwordForm.querySelector('[name="password"]')?.value || '';
                const confirmation = passwordForm.querySelector('[name="password_confirmation"]')?.value || '';

                let valid = true;
                if (!current) {
                    setPasswordFieldError('current_password', 'Введите текущий пароль.');
                    valid = false;
                }
                if (!next) {
                    setPasswordFieldError('password', 'Придумайте новый пароль.');
                    valid = false;
                } else if (next.length < 6) {
                    setPasswordFieldError('password', 'Новый пароль должен содержать минимум 6 символов.');
                    valid = false;
                } else if (current && next === current) {
                    setPasswordFieldError('password', 'Новый пароль должен отличаться от текущего.');
                    valid = false;
                }
                if (!confirmation) {
                    setPasswordFieldError('password_confirmation', 'Повторите новый пароль.');
                    valid = false;
                } else if (next && confirmation !== next) {
                    setPasswordFieldError('password_confirmation', 'Пароли не совпадают.');
                    valid = false;
                }
                if (!valid) return;
                if (submitButton?.classList.contains('is-loading')) return;

                setPasswordLoading(true);
                try {
                    const response = await fetch('/user/updatePassword', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            current_password: current,
                            password: next,
                            password_confirmation: confirmation,
                        }),
                    });

                    let data = null;
                    try {
                        data = await response.json();
                    } catch (error) {
                        data = null;
                    }

                    if (!response.ok || !data || !data.success) {
                        const errors = data && data.errors && typeof data.errors === 'object' ? data.errors : {};
                        ['current_password', 'password', 'password_confirmation'].forEach((key) => {
                            const value = errors[key];
                            if (Array.isArray(value) && value.length) {
                                setPasswordFieldError(key, String(value[0]));
                            } else if (typeof value === 'string' && value.trim() !== '') {
                                setPasswordFieldError(key, value);
                            }
                        });
                        if (!passwordForm.querySelector('.tm-field.has-error')) {
                            if (formError) {
                                if (formErrorText) formErrorText.textContent = (data && data.message) || 'Не удалось изменить пароль. Попробуйте ещё раз.';
                                formError.hidden = false;
                            }
                        }
                        return;
                    }

                    if (passwordDialog?.open) passwordDialog.close();
                    passwordForm.reset();
                    clearPasswordErrors();
                    showToast('Пароль изменён');
                } catch (error) {
                    if (formError) {
                        if (formErrorText) formErrorText.textContent = 'Не удалось изменить пароль. Проверьте соединение и попробуйте ещё раз.';
                        formError.hidden = false;
                    }
                } finally {
                    setPasswordLoading(false);
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initRedesign);
    } else {
        initRedesign();
    }
})();
