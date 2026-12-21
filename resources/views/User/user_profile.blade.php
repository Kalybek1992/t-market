@extends('main')

@section('title', 'Личный кабинет — T-MARKET')
@section('meta_description', 'Личный кабинет покупателя T-MARKET: контактные данные, адрес доставки, заказы и статусы покупок.')
@section('canonical', url('/profile'))
@section('robots', 'noindex, follow')

@section('content')
    @php
        $formatProfilePhone = static function ($phone) {
            $digits = preg_replace('/\D+/', '', (string) $phone);
            if (str_starts_with($digits, '996') && strlen($digits) >= 12) {
                $digits = substr($digits, -9);
            }
            $digits = substr($digits, 0, 9);
            $out = '+996';
            if (strlen($digits) > 0) $out .= ' (' . substr($digits, 0, 3);
            if (strlen($digits) >= 3) $out .= ')';
            if (strlen($digits) > 3) $out .= ' ' . substr($digits, 3, 2);
            if (strlen($digits) > 5) $out .= '-' . substr($digits, 5, 2);
            if (strlen($digits) > 7) $out .= '-' . substr($digits, 7, 2);
            return $out;
        };

        $userPhoneFormatted = $formatProfilePhone($user->phone ?? '');
        $userDisplayName = trim((string) ($user->name ?? ''));
        $avatarInitial = mb_strtoupper(mb_substr($userDisplayName !== '' ? $userDisplayName : (string) ($user->phone ?? ''), 0, 1)) ?: 'T';
        $ordersList = is_array($orders ?? null) ? $orders : (array) ($orders ?? []);
        $orderGroups = group_user_orders($ordersList);
        $ordersCount = count($orderGroups);
        $basketQuantity = (int) ($basket_quantity ?? 0);
        $userRegionId = $user->regions_id ?? $user->region_id ?? '';
        $userDistrictId = $user->districts_id ?? $user->district_id ?? '';
        $shop = (!empty($user_shop) && is_object($user_shop)) ? $user_shop : null;
        $profileUnreadNotifications = function_exists('notifications_unread_count') ? notifications_unread_count() : 0;

        $profileMenuItems = [
            [
                'label' => 'Заказы',
                'url' => url('/orders'),
                'icon' => 'package',
                'badge' => $ordersCount > 0 ? (string) $ordersCount : null,
                'active' => false,
            ],
            [
                'label' => 'Уведомления',
                'url' => url('/notifications'),
                'icon' => 'bell',
                'badge' => $profileUnreadNotifications > 0 ? (string) $profileUnreadNotifications : null,
                'active' => false,
            ],
            [
                'label' => 'Корзина',
                'url' => url('/cart'),
                'icon' => 'cart',
                'badge' => $basketQuantity > 0 ? (string) $basketQuantity : null,
                'active' => false,
            ],
            [
                'label' => 'Поддержка',
                'url' => url('/support'),
                'icon' => 'support',
                'badge' => null,
                'active' => false,
            ],
            [
                'label' => 'Настройки',
                'url' => url('/profile'),
                'icon' => 'user',
                'badge' => null,
                'active' => true,
            ],
        ];
    @endphp

    @include('Partials.breadcrumbs', ['items' => [['name' => 'Личный кабинет']]])

    <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261234a">

    <div class="tm-redesign tm-page-profile" data-profile-name="{{ $userDisplayName }}">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            <header class="tm-page-head tm-reveal">
                <div>
                    <h1 class="tm-display">Личный кабинет</h1>
                    <p class="tm-lead">Заказы, уведомления, корзина, поддержка и настройки профиля — в одном месте.</p>
                </div>
                <div class="tm-page-head__actions tm-profile-mobile-menu-wrap">
                    <button type="button"
                            class="tm-profile-menu-toggle"
                            data-profile-menu-toggle
                            aria-expanded="false"
                            aria-controls="tmProfileMenuMobile"
                            aria-label="Меню профиля">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/>
                            <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/>
                            <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/>
                            <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>
                        </svg>
                    </button>
                    <nav class="tm-profile-menu-dropdown" id="tmProfileMenuMobile" aria-label="Меню профиля" hidden>
                        @foreach($profileMenuItems as $menuItem)
                            <a class="tm-profile-menu__item{{ $menuItem['active'] ? ' is-active' : '' }}"
                               href="{{ $menuItem['url'] }}"
                               @if($menuItem['active']) aria-current="page" @endif>
                                <span class="tm-profile-menu__icon">@include('Partials.icon', ['name' => $menuItem['icon']])</span>
                                <span class="tm-profile-menu__label">{{ $menuItem['label'] }}</span>
                                @if($menuItem['badge'] !== null)
                                    <span class="tm-profile-menu__badge">{{ $menuItem['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
            </header>

            <section class="tm-bezel tm-bezel--soft tm-reveal" aria-label="Профиль покупателя">
                <div class="tm-bezel__inner tm-identity">
                    <div class="tm-avatar" aria-hidden="true">{{ $avatarInitial }}</div>
                    <div class="tm-identity__main">
                        <div class="tm-identity__name" data-profile-value="name">{{ $userDisplayName !== '' ? $userDisplayName : 'Покупатель T-MARKET' }}</div>
                        <div class="tm-identity__phone" data-profile-value="phone">{{ $userPhoneFormatted }}</div>
                        <p class="tm-identity__meta">
                            <span>@include('Partials.icon', ['name' => 'user']) {{ $userDisplayName !== '' ? 'Покупатель T-MARKET' : 'Личный кабинет' }}</span>
                            <span>@include('Partials.icon', ['name' => 'truck']) Доставка по Кыргызстану</span>
                            <span>@include('Partials.icon', ['name' => 'wallet']) Оплата после обработки заказа</span>
                        </p>
                    </div>
                    <button type="button" class="tm-btn tm-btn--secondary tm-btn--sm" data-edit-field="phone">
                        @include('Partials.icon', ['name' => 'edit', 'size' => 15])
                        Изменить номер
                    </button>
                </div>
            </section>

            <div class="tm-profile-shell">
                <aside class="tm-profile-menu tm-reveal" aria-label="Меню личного кабинета">
                    <div class="tm-profile-menu__title">Мой аккаунт</div>
                    <nav class="tm-profile-menu__nav" aria-label="Разделы личного кабинета">
                        @foreach($profileMenuItems as $menuItem)
                            <a class="tm-profile-menu__item{{ $menuItem['active'] ? ' is-active' : '' }}"
                               href="{{ $menuItem['url'] }}"
                               @if($menuItem['active']) aria-current="page" @endif>
                                <span class="tm-profile-menu__icon">@include('Partials.icon', ['name' => $menuItem['icon']])</span>
                                <span class="tm-profile-menu__label">{{ $menuItem['label'] }}</span>
                                @if($menuItem['badge'] !== null)
                                    <span class="tm-profile-menu__badge">{{ $menuItem['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </aside>

                <div class="tm-profile-content">
                    @if($shop)
                        <article class="tm-bezel tm-bezel--accent tm-reveal">
                            <div class="tm-bezel__inner">
                                <div class="tm-panel-head">
                                    <div>
                                        <h2>Ваш магазин</h2>
                                        <p>Витрина магазина и управление товарами</p>
                                    </div>
                                    <span class="tm-tag">Магазин</span>
                                </div>
                                <div class="tm-shop-name">{{ $shop->shop_name ?? 'Ваш магазин' }}</div>
                                <p class="tm-shop-note">Добавляйте новые товары и управляйте ассортиментом — всё в одном кабинете.</p>
                                <a href="{{ url('/shop/addProductPage') }}" class="tm-btn tm-btn--primary tm-btn--wide">
                                    Добавить товар
                                    <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'plus', 'size' => 15])</span>
                                </a>
                            </div>
                        </article>
                    @endif

                    <article class="tm-bezel tm-reveal">
                        <div class="tm-bezel__inner">
                            <div class="tm-panel-head">
                                <div>
                                    <h2>Настройки профиля</h2>
                                    <p>Личные данные и адрес доставки</p>
                                </div>
                            </div>

                            <dl class="tm-info-list">
                                <div>
                                    <dt>Имя</dt>
                                    <dd>
                                        <span data-profile-value="name">{{ $userDisplayName !== '' ? $userDisplayName : 'Не указано' }}</span>
                                        <button type="button" class="tm-inline-action" data-edit-field="name">
                                            @include('Partials.icon', ['name' => 'edit'])
                                            Изменить
                                        </button>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Телефон</dt>
                                    <dd>
                                        <span data-profile-value="phone">{{ $userPhoneFormatted }}</span>
                                        <button type="button" class="tm-inline-action" data-edit-field="phone">
                                            @include('Partials.icon', ['name' => 'edit'])
                                            Изменить
                                        </button>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Пароль</dt>
                                    <dd>
                                        <span>••••••••</span>
                                        <button type="button" class="tm-inline-action" data-dialog-open="tmPasswordDialog">
                                            @include('Partials.icon', ['name' => 'edit'])
                                            Изменить
                                        </button>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Область</dt>
                                    <dd>
                                        <span data-profile-value="region">{{ $user->regions_name ?? 'Не указана' }}</span>
                                        <button type="button" class="tm-inline-action" data-edit-field="region">
                                            @include('Partials.icon', ['name' => 'edit'])
                                            Изменить
                                        </button>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Район</dt>
                                    <dd>
                                        <span data-profile-value="district">{{ $user->districts_name ?? 'Не указан' }}</span>
                                        <button type="button" class="tm-inline-action" data-edit-field="district">
                                            @include('Partials.icon', ['name' => 'edit'])
                                            Изменить
                                        </button>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Адрес</dt>
                                    <dd>
                                        <span data-profile-value="address">{{ $user->address ?? 'Не указан' }}</span>
                                        <button type="button" class="tm-inline-action" data-edit-field="address">
                                            @include('Partials.icon', ['name' => 'edit'])
                                            Изменить
                                        </button>
                                    </dd>
                                </div>
                            </dl>

                            <div class="tm-profile-settings-footer">
                                <button type="button" class="tm-btn tm-btn--ghost tm-profile-logout-btn" data-dialog-open="tmLogoutDialog">
                                    @include('Partials.icon', ['name' => 'logout', 'size' => 16])
                                    Выйти из аккаунта
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>

        <!-- Редактирование поля: выезжающая панель -->
        <dialog class="tm-dialog tm-dialog--sheet" id="tmEditDialog" aria-labelledby="tmEditTitle">
            <form class="tm-dialog__surface" id="tmEditForm" method="dialog" novalidate>
                <div class="tm-dialog__head">
                    <h2 id="tmEditTitle">Изменить данные</h2>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Изменения сразу попадут в оформление заказов. Проверьте данные перед сохранением.</p>

                    <div class="tm-field" id="tmEditStandard">
                        <label for="tmEditInput" id="tmEditLabel">Новое значение</label>
                        <input class="tm-input" id="tmEditInput" name="value" type="text" autocomplete="off">
                        <p class="tm-field-hint" id="tmEditHint"></p>
                    </div>

                    <div class="tm-region-fields" id="tmEditRegion" hidden>
                        <div class="tm-field">
                            <label for="tmEditRegionSelect">Область</label>
                            <select class="tm-input"
                                    id="tmEditRegionSelect"
                                    name="region"
                                    data-current-region="{{ $userRegionId }}">
                                <option value="">Выберите область</option>
                                @foreach(($regions ?? []) as $region)
                                    <option value="{{ $region->id }}" {{ (string) $userRegionId === (string) $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="tm-field">
                            <label for="tmEditDistrictSelect">Район</label>
                            <select class="tm-input"
                                    id="tmEditDistrictSelect"
                                    name="district"
                                    data-current-district="{{ $userDistrictId }}">
                                <option value="{{ $userDistrictId }}" selected>{{ $user->districts_name ?? 'Выберите район' }}</option>
                            </select>
                        </div>
                        <p class="tm-field-hint">Область и район используются при оформлении доставки.</p>
                    </div>

                    <p class="tm-field-error" id="tmEditError" role="alert" hidden></p>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Отмена</button>
                    <button type="submit" class="tm-btn tm-btn--primary" id="tmEditSubmit">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" id="tmEditSubmitLabel">Сохранить</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </form>
        </dialog>

        <!-- Смена пароля -->
        <dialog class="tm-dialog tm-dialog--compact tm-password-dialog" id="tmPasswordDialog" aria-labelledby="tmPasswordTitle">
            <form class="tm-dialog__surface" id="tmPasswordForm" method="dialog" novalidate>
                <div class="tm-dialog__head">
                    <h2 id="tmPasswordTitle">Изменение пароля</h2>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Введите текущий пароль и придумайте новый — минимум 6 символов.</p>

                    <div class="tm-field" data-field="current_password">
                        <label for="tmPasswordCurrent">Текущий пароль</label>
                        <div class="tm-input-wrap">
                            <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                            <input class="tm-input tm-input--icon tm-input--password"
                                   type="password"
                                   id="tmPasswordCurrent"
                                   name="current_password"
                                   placeholder="Введите текущий пароль"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    class="tm-input-toggle"
                                    data-password-toggle
                                    aria-label="Показать пароль"
                                    aria-pressed="false">
                                <span class="tm-input-toggle__show" aria-hidden="true">@include('Partials.icon', ['name' => 'eye', 'size' => 18])</span>
                                <span class="tm-input-toggle__hide" aria-hidden="true">@include('Partials.icon', ['name' => 'eye-off', 'size' => 18])</span>
                            </button>
                        </div>
                        <p class="tm-field-error" id="tmPasswordCurrentError" role="alert" hidden></p>
                    </div>

                    <div class="tm-field" data-field="password">
                        <div class="tm-auth-label-row">
                            <label for="tmPasswordNew">Новый пароль</label>
                            <span class="tm-field-hint">Минимум 6 символов</span>
                        </div>
                        <div class="tm-input-wrap">
                            <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                            <input class="tm-input tm-input--icon tm-input--password"
                                   type="password"
                                   id="tmPasswordNew"
                                   name="password"
                                   placeholder="Придумайте новый пароль"
                                   autocomplete="new-password"
                                   minlength="6"
                                   required>
                            <button type="button"
                                    class="tm-input-toggle"
                                    data-password-toggle
                                    aria-label="Показать пароль"
                                    aria-pressed="false">
                                <span class="tm-input-toggle__show" aria-hidden="true">@include('Partials.icon', ['name' => 'eye', 'size' => 18])</span>
                                <span class="tm-input-toggle__hide" aria-hidden="true">@include('Partials.icon', ['name' => 'eye-off', 'size' => 18])</span>
                            </button>
                        </div>
                        <p class="tm-field-error" id="tmPasswordNewError" role="alert" hidden></p>
                    </div>

                    <div class="tm-field" data-field="password_confirmation">
                        <label for="tmPasswordConfirm">Повторите новый пароль</label>
                        <div class="tm-input-wrap">
                            <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                            <input class="tm-input tm-input--icon tm-input--password"
                                   type="password"
                                   id="tmPasswordConfirm"
                                   name="password_confirmation"
                                   placeholder="Ещё раз"
                                   autocomplete="new-password"
                                   minlength="6"
                                   required>
                            <button type="button"
                                    class="tm-input-toggle"
                                    data-password-toggle
                                    aria-label="Показать пароль"
                                    aria-pressed="false">
                                <span class="tm-input-toggle__show" aria-hidden="true">@include('Partials.icon', ['name' => 'eye', 'size' => 18])</span>
                                <span class="tm-input-toggle__hide" aria-hidden="true">@include('Partials.icon', ['name' => 'eye-off', 'size' => 18])</span>
                            </button>
                        </div>
                        <p class="tm-field-error" id="tmPasswordConfirmError" role="alert" hidden></p>
                    </div>

                    <div class="tm-note tm-note--error tm-auth-form-error" id="tmPasswordError" role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span id="tmPasswordErrorText" data-form-error-text></span>
                    </div>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Отмена</button>
                    <button type="submit" class="tm-btn tm-btn--primary" id="tmPasswordSubmit">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" id="tmPasswordSubmitLabel">Изменить пароль</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </form>
        </dialog>

        <!-- Подтверждение выхода -->
        <dialog class="tm-dialog tm-dialog--compact" id="tmLogoutDialog" aria-labelledby="tmLogoutTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <h2 id="tmLogoutTitle">Выйти из аккаунта?</h2>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Заказы и избранное сохранятся. Для новых покупок понадобится снова войти по номеру телефона.</p>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Остаться</button>
                    <a href="{{ url('/logout') }}" class="tm-btn tm-btn--danger">Выйти</a>
                </div>
            </div>
        </dialog>
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261233a" defer></script>
@endsection
