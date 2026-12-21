@extends('main')

@section('title', 'Настройки профиля — T-MARKET')
@section('meta_description', 'Настройки профиля покупателя T-MARKET: имя, телефон, пароль, область, район и адрес доставки.')
@section('canonical', url('/profile/settings'))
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
        $userRegionId = $user->regions_id ?? $user->region_id ?? '';
        $userDistrictId = $user->districts_id ?? $user->district_id ?? '';
        $shop = (!empty($user_shop) && is_object($user_shop)) ? $user_shop : null;
    @endphp

    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Настройки'],
        ],
    ])

    <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261252a">

    <div class="tm-redesign tm-page-profile" data-profile-name="{{ $userDisplayName }}">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            @component('Partials.profile_cabinet', ['active' => 'settings'])
                <header class="tm-page-head tm-reveal">
                    <div>
                        <h1 class="tm-display">Настройки профиля</h1>
                        <p class="tm-lead">Имя, телефон, пароль и адрес доставки — изменения сразу применяются при оформлении заказов.</p>
                    </div>
                </header>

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
                                <h2>Личные данные</h2>
                                <p>Контактная информация и адрес доставки</p>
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
            @endcomponent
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

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261240a" defer></script>
@endsection
