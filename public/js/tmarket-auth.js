(() => {
    'use strict';

    const ICON_ERROR = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5h.01"/></svg>';

    function initAuth() {
        const root = document.querySelector('.tm-page-auth');
        if (!root) return;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function formatKgPhone(value) {
            let digits = String(value || '').replace(/\D/g, '');
            if (digits.startsWith('996')) digits = digits.slice(3);
            if (digits.length === 10 && digits.startsWith('0')) digits = digits.slice(1);
            digits = digits.slice(0, 9);

            let output = '+996';
            if (digits.length > 0) output += ` (${digits.slice(0, 3)}`;
            if (digits.length >= 3) output += ')';
            if (digits.length > 3) output += ` ${digits.slice(3, 5)}`;
            if (digits.length > 5) output += `-${digits.slice(5, 7)}`;
            if (digits.length > 7) output += `-${digits.slice(7, 9)}`;
            return output;
        }

        function getPhoneDigits(value) {
            let digits = String(value || '').replace(/\D/g, '');
            if (digits.startsWith('996')) digits = digits.slice(3);
            if (digits.length === 10 && digits.startsWith('0')) digits = digits.slice(1);
            return digits.slice(0, 9);
        }

        function formatPrice(value) {
            const number = Number(value);
            if (!Number.isFinite(number)) return '';
            return new Intl.NumberFormat('ru-RU').format(number).replace(/\u00A0/g, ' ');
        }

        function setFieldError(form, name, message) {
            const field = form.querySelector(`[data-field="${name}"]`);
            if (!field) return;
            field.classList.toggle('has-error', Boolean(message));
            const errorEl = field.querySelector('.tm-field-error');
            if (!errorEl) return;
            errorEl.hidden = !message;
            if (message) {
                errorEl.innerHTML = ICON_ERROR + '<span></span>';
                const textEl = errorEl.querySelector('span');
                if (textEl) textEl.textContent = message;
            } else {
                errorEl.textContent = '';
            }
        }

        function clearFieldError(form, name) {
            if (!name) return;
            setFieldError(form, name, '');
        }

        function setFormError(form, message) {
            const errorBox = form.querySelector('[data-form-error]');
            if (!errorBox) return;
            const textEl = errorBox.querySelector('[data-form-error-text]') || errorBox;
            textEl.textContent = message || '';
            errorBox.hidden = !message;
        }

        function setLoading(button, loading, loadingLabel) {
            if (!button) return;
            const labelEl = button.querySelector('.tm-btn__label');
            if (labelEl) {
                if (!button.dataset.defaultLabel) {
                    button.dataset.defaultLabel = labelEl.textContent || '';
                }
                labelEl.textContent = loading
                    ? (loadingLabel || button.dataset.loadingLabel || 'Подождите…')
                    : button.dataset.defaultLabel;
            }
            button.classList.toggle('is-loading', loading);
            button.disabled = loading;
            button.setAttribute('aria-busy', loading ? 'true' : 'false');
        }

        function focusFirstError(form) {
            const firstField = form.querySelector('.tm-field.has-error');
            if (!firstField) return;
            const input = firstField.querySelector('input, select');
            if (input) {
                input.focus({ preventScroll: true });
                const rect = input.getBoundingClientRect();
                if (rect.top < 0 || rect.bottom > window.innerHeight) {
                    input.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
                }
            }
        }

        // Phone mask
        root.querySelectorAll('[data-phone-mask]').forEach((input) => {
            input.addEventListener('input', () => {
                const formatted = formatKgPhone(input.value);
                if (input.value !== formatted) input.value = formatted;
                const form = input.closest('form');
                if (form) {
                    clearFieldError(form, 'phone');
                    setFormError(form, '');
                }
            });

            input.addEventListener('focus', () => {
                if (!input.value.trim()) {
                    input.value = '+996 ';
                }
            });
        });

        // Password visibility toggle
        root.querySelectorAll('[data-password-toggle]').forEach((button) => {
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

        // Clear field errors as soon as the user edits a value
        root.querySelectorAll('.tm-auth-form').forEach((form) => {
            form.querySelectorAll('input, select').forEach((input) => {
                const eventName = input.tagName === 'SELECT' ? 'change' : 'input';
                input.addEventListener(eventName, () => {
                    clearFieldError(form, input.name);
                    setFormError(form, '');
                    if (input.name === 'password') {
                        clearFieldError(form, 'password');
                    }
                });
            });
        });

        // Login form
        const loginForm = root.querySelector('[data-login-form]');
        if (loginForm) {
            const submitButton = loginForm.querySelector('[data-submit-button]');
            const phoneInput = loginForm.querySelector('[name="phone"]');
            const passwordInput = loginForm.querySelector('[name="password"]');

            loginForm.addEventListener('submit', (event) => {
                event.preventDefault();
                setFormError(loginForm, '');
                clearFieldError(loginForm, 'phone');
                clearFieldError(loginForm, 'password');

                let valid = true;
                const digits = getPhoneDigits(phoneInput?.value || '');
                const password = passwordInput?.value || '';

                if (!digits) {
                    setFieldError(loginForm, 'phone', 'Введите номер телефона.');
                    valid = false;
                } else if (digits.length !== 9) {
                    setFieldError(loginForm, 'phone', 'Введите номер полностью: +996 и 9 цифр.');
                    valid = false;
                }

                if (!password) {
                    setFieldError(loginForm, 'password', 'Введите пароль.');
                    valid = false;
                } else if (password.length < 6) {
                    setFieldError(loginForm, 'password', 'Пароль должен содержать минимум 6 символов.');
                    valid = false;
                }

                if (!valid) {
                    focusFirstError(loginForm);
                    return;
                }

                if (submitButton?.classList.contains('is-loading')) return;
                setLoading(submitButton, true, 'Входим…');

                fetch('/user/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        phone: phoneInput.value,
                        password: password,
                    }),
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        return { ok: response.ok, status: response.status, data: data || {} };
                    })
                    .then((result) => {
                        if (result.ok && result.data.authenticated) {
                            window.location.href = result.data.redirect_url || '/';
                            return;
                        }
                        if (result.data.errors && result.status === 422) {
                            Object.keys(result.data.errors).forEach((key) => {
                                const value = result.data.errors[key];
                                const message = Array.isArray(value) ? value[0] : String(value);
                                setFieldError(loginForm, key, message);
                            });
                            focusFirstError(loginForm);
                            return;
                        }
                        setFormError(loginForm, 'Неверный номер телефона или пароль. Проверьте данные и попробуйте ещё раз.');
                        passwordInput?.focus({ preventScroll: true });
                    })
                    .catch(() => {
                        setFormError(loginForm, 'Не удалось войти. Проверьте соединение и попробуйте ещё раз.');
                    })
                    .finally(() => {
                        setLoading(submitButton, false);
                    });
            });
        }

        // Registration form
        const registerForm = root.querySelector('[data-register-form]');
        if (registerForm) {
            const submitButton = registerForm.querySelector('[data-submit-button]');
            const nameInput = registerForm.querySelector('[name="name"]');
            const phoneInput = registerForm.querySelector('[name="phone"]');
            // TODO: временно отключено — поля области/района скрыты, список городов и стоимость доставки не используем.
            // const regionSelect = registerForm.querySelector('[name="region"]');
            // const districtSelect = registerForm.querySelector('[name="district"]');
            const addressInput = registerForm.querySelector('[name="address"]');
            const passwordInput = registerForm.querySelector('[name="password"]');
            // const deliveryHint = registerForm.querySelector('[data-delivery-hint]');
            const successDialog = root.querySelector('#successDialog');
            const successMessage = root.querySelector('#successMessage');
            const confirmRedirect = root.querySelector('#confirmRedirect');

            let redirectUrl = '';
            let redirectStarted = false;

            // TODO: временно отключено — загрузка районов и подсказка со стоимостью доставки по городу/району.
            /*
            let districtLoadSeq = 0;

            function setDistrictPlaceholder(text) {
                if (!districtSelect) return;
                districtSelect.innerHTML = '';
                const option = document.createElement('option');
                option.value = '';
                option.textContent = text;
                option.selected = true;
                districtSelect.appendChild(option);
            }

            function hideDeliveryHint() {
                if (!deliveryHint) return;
                deliveryHint.hidden = true;
                deliveryHint.textContent = '';
            }

            function loadDistricts(regionId) {
                if (!districtSelect) return;
                const seq = ++districtLoadSeq;
                hideDeliveryHint();
                clearFieldError(registerForm, 'district');

                if (!regionId) {
                    setDistrictPlaceholder('Сначала область');
                    districtSelect.disabled = true;
                    return;
                }

                setDistrictPlaceholder('Загрузка…');
                districtSelect.disabled = true;

                fetch('/registration/getDistricts?region_id=' + encodeURIComponent(regionId), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                    .then((response) => {
                        if (!response.ok) throw new Error('districts_failed');
                        return response.json();
                    })
                    .then((data) => {
                        if (seq !== districtLoadSeq) return;

                        districtSelect.innerHTML = '';
                        const placeholder = document.createElement('option');
                        placeholder.value = '';
                        placeholder.textContent = 'Выберите район';
                        placeholder.selected = true;
                        districtSelect.appendChild(placeholder);

                        const districts = Array.isArray(data) ? data : [];
                        districts.forEach((district) => {
                            const option = document.createElement('option');
                            option.value = district.id;
                            option.textContent = district.name || '';
                            if (district.prise_delivery !== undefined && district.prise_delivery !== null) {
                                option.dataset.price = district.prise_delivery;
                            }
                            districtSelect.appendChild(option);
                        });

                        if (districts.length === 0) {
                            placeholder.textContent = 'Нет районов';
                            districtSelect.disabled = true;
                        } else {
                            districtSelect.disabled = false;
                        }
                    })
                    .catch(() => {
                        if (seq !== districtLoadSeq) return;
                        setDistrictPlaceholder('Ошибка загрузки');
                        districtSelect.disabled = true;
                        setFieldError(registerForm, 'district', 'Не удалось загрузить районы. Выберите область ещё раз.');
                    });
            }

            regionSelect?.addEventListener('change', () => {
                clearFieldError(registerForm, 'region');
                loadDistricts(regionSelect.value);
            });

            districtSelect?.addEventListener('change', () => {
                clearFieldError(registerForm, 'district');
                const selected = districtSelect.options[districtSelect.selectedIndex];
                const price = selected?.dataset?.price;
                if (selected?.value && price !== undefined && price !== '') {
                    const formatted = formatPrice(price);
                    if (formatted && deliveryHint) {
                        deliveryHint.textContent = `Стоимость доставки по району: ${formatted} KGS`;
                        deliveryHint.hidden = false;
                    }
                } else {
                    hideDeliveryHint();
                }
            });
            */

            registerForm.addEventListener('submit', (event) => {
                event.preventDefault();
                setFormError(registerForm, '');
                ['name', 'phone', 'address', 'password'].forEach((name) => clearFieldError(registerForm, name));

                let valid = true;
                const name = (nameInput?.value || '').trim();
                const phoneDigits = getPhoneDigits(phoneInput?.value || '');
                // TODO: временно отключено — область/район не проверяем и не отправляем.
                // const region = regionSelect?.value || '';
                // const district = districtSelect?.value || '';
                const address = (addressInput?.value || '').trim();
                const password = passwordInput?.value || '';

                if (!name) {
                    setFieldError(registerForm, 'name', 'Укажите имя.');
                    valid = false;
                } else if (name.length < 2) {
                    setFieldError(registerForm, 'name', 'Имя должно содержать минимум 2 символа.');
                    valid = false;
                } else if (name.length > 120) {
                    setFieldError(registerForm, 'name', 'Имя не должно превышать 120 символов.');
                    valid = false;
                }

                if (!phoneDigits) {
                    setFieldError(registerForm, 'phone', 'Введите номер телефона.');
                    valid = false;
                } else if (phoneDigits.length !== 9) {
                    setFieldError(registerForm, 'phone', 'Введите номер полностью: +996 и 9 цифр.');
                    valid = false;
                }

                // TODO: временно отключено — выбор области/района не требуется.
                // if (!region) {
                //     setFieldError(registerForm, 'region', 'Выберите область.');
                //     valid = false;
                // }
                //
                // if (!district) {
                //     setFieldError(registerForm, 'district', region ? 'Выберите район.' : 'Сначала выберите область.');
                //     valid = false;
                // }

                if (!address) {
                    setFieldError(registerForm, 'address', 'Укажите адрес доставки.');
                    valid = false;
                } else if (address.length > 255) {
                    setFieldError(registerForm, 'address', 'Адрес не должен превышать 255 символов.');
                    valid = false;
                }

                if (!password) {
                    setFieldError(registerForm, 'password', 'Введите пароль.');
                    valid = false;
                } else if (password.length < 6) {
                    setFieldError(registerForm, 'password', 'Пароль должен содержать минимум 6 символов.');
                    valid = false;
                }

                if (!valid) {
                    focusFirstError(registerForm);
                    return;
                }

                if (submitButton?.classList.contains('is-loading')) return;
                setLoading(submitButton, true, 'Создаём аккаунт…');

                const formData = new FormData(registerForm);

                fetch('/registration/registerUser', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            data = null;
                        }
                        if (!response.ok) {
                            const error = new Error(data?.message || 'register_failed');
                            error.data = data || {};
                            throw error;
                        }
                        return data || {};
                    })
                    .then((data) => {
                        redirectUrl = data.redirect_url || '/';
                        const welcomeName = (nameInput?.value || '').trim();

                        if (successMessage) {
                            successMessage.textContent = welcomeName
                                ? `${welcomeName}, добро пожаловать в T-MARKET. Аккаунт создан — теперь можно оформлять заказы.`
                                : 'Регистрация прошла успешно. Аккаунт создан — теперь можно оформлять заказы.';
                        }

                        if (successDialog && typeof successDialog.showModal === 'function') {
                            successDialog.showModal();
                        } else {
                            finishSuccess();
                        }
                    })
                    .catch((error) => {
                        const data = error && error.data ? error.data : {};
                        let hasFieldErrors = false;

                        if (data.errors && typeof data.errors === 'object') {
                            Object.keys(data.errors).forEach((key) => {
                                const value = data.errors[key];
                                const message = Array.isArray(value) ? value[0] : String(value);
                                setFieldError(registerForm, key, message);
                                hasFieldErrors = true;
                            });
                        }

                        if (hasFieldErrors) {
                            focusFirstError(registerForm);
                        } else {
                            setFormError(registerForm, data.message || 'Не удалось зарегистрироваться. Проверьте данные и попробуйте ещё раз.');
                        }
                    })
                    .finally(() => {
                        setLoading(submitButton, false);
                    });
            });

            function finishSuccess() {
                if (redirectStarted) return;
                redirectStarted = true;
                if (redirectUrl) window.location.href = redirectUrl;
            }

            confirmRedirect?.addEventListener('click', () => {
                if (successDialog?.open) {
                    successDialog.close();
                }
                finishSuccess();
            });

            successDialog?.addEventListener('close', () => {
                if (redirectUrl) finishSuccess();
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAuth);
    } else {
        initAuth();
    }
})();
