@extends('main')

@section('title', 'Регистрация — T-MARKET Кыргызстан')
@section('meta_description', 'Регистрация покупателя в T-MARKET: укажите имя, телефон, область, район и адрес доставки.')
@section('canonical', url('/register'))
@section('robots', 'noindex, follow')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <div class="tm-redesign tm-page-auth tm-page-auth--register">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            <div class="tm-auth-layout">
                <aside class="tm-auth-aside tm-reveal">
                    <div class="tm-auth-brand" aria-label="T-MARKET">
                        <span class="tm-auth-brand__t" aria-hidden="true">T</span>
                        <span class="tm-auth-brand__market" aria-hidden="true">MARKET</span>
                    </div>

                    <h1 class="tm-auth-title">Создайте аккаунт T-MARKET</h1>
                    <p class="tm-auth-lead">Укажите имя, номер телефона и адрес доставки — после регистрации можно сразу оформлять заказы.</p>

                    <ul class="tm-auth-points" aria-label="Преимущества T-MARKET">
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'cart'])</span>
                            <span>Большой выбор товаров в каталоге</span>
                        </li>
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'wallet'])</span>
                            <span>Оплата после обработки заказа</span>
                        </li>
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'truck'])</span>
                            <span>Карго-доставка по Кыргызстану</span>
                        </li>
                    </ul>
                </aside>

                <section class="tm-auth-card tm-bezel tm-bezel--soft tm-reveal" aria-label="Форма регистрации">
                    <div class="tm-bezel__inner">
                        <div class="tm-auth-card__head">
                            <h2>Регистрация</h2>
                            <p>Заполните данные покупателя, чтобы создать аккаунт T-MARKET.</p>
                        </div>

                        <form id="registrationForm" class="tm-auth-form" data-register-form novalidate>
                            <div class="tm-auth-form-grid">
                                <div class="tm-field" data-field="name">
                                    <label for="name">Имя</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'user', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon"
                                               type="text"
                                               id="name"
                                               name="name"
                                               placeholder="Например, Азамат"
                                               autocomplete="name"
                                               maxlength="120"
                                               required>
                                    </div>
                                    <p class="tm-field-error" id="nameError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="phone">
                                    <label for="phone">Номер телефона</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'phone', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon"
                                               type="tel"
                                               id="phone"
                                               name="phone"
                                               placeholder="+996 (700) 00-00-01"
                                               autocomplete="tel"
                                               inputmode="tel"
                                               data-phone-mask
                                               required>
                                    </div>
                                    <p class="tm-field-error" id="phoneError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="region">
                                    <label for="region">Область</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'map-pin', 'size' => 18])</span>
                                        <select class="tm-input tm-input--select" id="region" name="region" required>
                                            <option value="" selected>Выберите область</option>
                                            @foreach(($regions ?? []) as $region)
                                                <option value="{{ $region->id }}">{{ $region->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <p class="tm-field-error" id="regionError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="district">
                                    <label for="district">Район</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'map-pin', 'size' => 18])</span>
                                        <select class="tm-input tm-input--select" id="district" name="district" required disabled>
                                            <option value="" selected>Сначала область</option>
                                        </select>
                                    </div>
                                    <p class="tm-field-error" id="districtError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field tm-field--full" data-field="address">
                                    <label for="address">Адрес доставки</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'map-pin', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon"
                                               type="text"
                                               id="address"
                                               name="address"
                                               placeholder="Улица, дом, квартира"
                                               autocomplete="street-address"
                                               maxlength="255"
                                               required>
                                    </div>
                                    <p class="tm-field-error" id="addressError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="password">
                                    <div class="tm-auth-label-row">
                                        <label for="password">Пароль</label>
                                        <span class="tm-field-hint">Минимум 6 символов</span>
                                    </div>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon tm-input--password"
                                               type="password"
                                               id="password"
                                               name="password"
                                               placeholder="Придумайте пароль"
                                               autocomplete="new-password"
                                               minlength="6"
                                               data-password-input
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
                                    <p class="tm-field-error" id="passwordError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="password_confirmation">
                                    <div class="tm-auth-label-row">
                                        <label for="password_confirmation">Повторите пароль</label>
                                        <span class="tm-field-hint">Ещё раз</span>
                                    </div>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon tm-input--password"
                                               type="password"
                                               id="password_confirmation"
                                               name="password_confirmation"
                                               placeholder="Повторите пароль"
                                               autocomplete="new-password"
                                               minlength="6"
                                               data-password-input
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
                                    <p class="tm-field-error" id="passwordConfirmationError" role="alert" hidden></p>
                                </div>
                            </div>

                            <div class="tm-note tm-note--error tm-auth-form-error" data-form-error role="alert" hidden>
                                @include('Partials.icon', ['name' => 'alert-circle'])
                                <span data-form-error-text></span>
                            </div>

                            <button type="submit"
                                    class="tm-btn tm-btn--primary tm-auth-submit"
                                    id="registerButton"
                                    data-submit-button
                                    data-loading-label="Создаём аккаунт…">
                                <span class="tm-btn__spinner" aria-hidden="true"></span>
                                <span class="tm-btn__label">Зарегистрироваться</span>
                                <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                            </button>
                        </form>

                        <p class="tm-auth-switch">Уже есть аккаунт? <a href="{{ url('/login') }}">Войти</a></p>
                        <p class="tm-auth-legal">
                            Регистрируясь, вы принимаете
                            <a href="{{ url('/terms') }}">условия использования</a>
                            и
                            <a href="{{ url('/privacy') }}">политику конфиденциальности</a>.
                        </p>
                    </div>
                </section>
            </div>
        </div>

        <dialog class="tm-dialog tm-dialog--compact" id="successDialog" aria-labelledby="successDialogTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div class="tm-success-head">
                        <span class="tm-success-icon" aria-hidden="true">@include('Partials.icon', ['name' => 'check-circle', 'size' => 24])</span>
                        <h2 id="successDialogTitle">Аккаунт создан</h2>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead" id="successMessage">Регистрация прошла успешно. Теперь можно оформлять заказы.</p>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--primary tm-btn--wide" id="confirmRedirect">
                        <span class="tm-btn__label">Готово</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </div>
        </dialog>
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261240a" defer></script>
    <script src="{{ asset('js/tmarket-auth.js') }}?v=20261231a" defer></script>
@endsection
