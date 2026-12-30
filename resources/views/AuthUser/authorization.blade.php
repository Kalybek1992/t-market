@extends('main')

@section('title', 'Вход в аккаунт — T-MARKET')
@section('meta_description', 'Вход в личный кабинет T-MARKET по номеру телефона и паролю.')
@section('canonical', url('/login'))
@section('robots', 'noindex, follow')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <div class="tm-redesign tm-page-auth tm-page-auth--login">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            <div class="tm-auth-layout">
                <aside class="tm-auth-aside tm-reveal">
                    <div class="tm-auth-brand" aria-label="T-MARKET">
                        <span class="tm-auth-brand__t" aria-hidden="true">T</span>
                        <span class="tm-auth-brand__market" aria-hidden="true">MARKET</span>
                    </div>

                    <h1 class="tm-auth-title">С возвращением в T-MARKET</h1>
                    <p class="tm-auth-lead">Войдите в аккаунт, чтобы оформлять заказы, следить за доставкой и сохранять избранные товары.</p>

                    <ul class="tm-auth-points" aria-label="Что доступно в личном кабинете">
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'package'])</span>
                            <span>Заказы и статусы доставки</span>
                        </li>
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'heart'])</span>
                            <span>Избранное и корзина сохраняются</span>
                        </li>
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'truck'])</span>
                            <span>Доставка по всем областям Кыргызстана</span>
                        </li>
                    </ul>
                </aside>

                <section class="tm-auth-card tm-bezel tm-bezel--soft tm-reveal" aria-label="Форма входа">
                    <div class="tm-bezel__inner">
                        <div class="tm-auth-card__head">
                            <h2>Вход в аккаунт</h2>
                            <p>Введите номер телефона и пароль от личного кабинета.</p>
                        </div>

                        <form id="loginForm" class="tm-auth-form" data-login-form novalidate>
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

                            <div class="tm-field" data-field="password">
                                <div class="tm-auth-label-row">
                                    <label for="password">Пароль</label>
                                    <a href="{{ url('/forgot-password') }}" class="tm-auth-forgot">Забыли пароль?</a>
                                </div>
                                <div class="tm-input-wrap">
                                    <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                                    <input class="tm-input tm-input--icon tm-input--password"
                                           type="password"
                                           id="password"
                                           name="password"
                                           placeholder="Введите пароль"
                                           autocomplete="current-password"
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

                            <div class="tm-note tm-note--error tm-auth-form-error" data-form-error role="alert" hidden>
                                @include('Partials.icon', ['name' => 'alert-circle'])
                                <span data-form-error-text></span>
                            </div>

                            <button type="submit"
                                    class="tm-btn tm-btn--primary tm-auth-submit"
                                    id="submitButton"
                                    data-submit-button
                                    data-loading-label="Входим…">
                                <span class="tm-btn__spinner" aria-hidden="true"></span>
                                <span class="tm-btn__label">Войти</span>
                                <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                            </button>
                        </form>

                        <p class="tm-auth-switch">Нет аккаунта? <a href="{{ url('/register') }}">Зарегистрироваться</a></p>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261240a" defer></script>
    <script src="{{ asset('js/tmarket-auth.js') }}?v=20261231a" defer></script>
@endsection
