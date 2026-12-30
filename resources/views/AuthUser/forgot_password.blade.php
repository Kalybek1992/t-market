@extends('main')

@section('title', 'Восстановление пароля — T-MARKET')
@section('meta_description', 'Восстановление доступа к личному кабинету T-MARKET по номеру телефона: код подтверждения и новый пароль.')
@section('canonical', url('/forgot-password'))
@section('robots', 'noindex, follow')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <div class="tm-redesign tm-page-auth tm-page-auth--recover">
        <a class="tm-skip" href="#tm-main-content">Перейти к содержимому</a>

        <div class="tm-wrap" id="tm-main-content">
            <div class="tm-auth-layout">
                <aside class="tm-auth-aside tm-reveal">
                    <div class="tm-auth-brand" aria-label="T-MARKET">
                        <span class="tm-auth-brand__t" aria-hidden="true">T</span>
                        <span class="tm-auth-brand__market" aria-hidden="true">MARKET</span>
                    </div>

                    <h1 class="tm-auth-title">Восстановление доступа</h1>
                    <p class="tm-auth-lead">Если забыли пароль — восстановите доступ по номеру телефона. Код подтверждения менеджер передаст вам в Telegram после проверки номера.</p>

                    <ul class="tm-auth-points" aria-label="Как проходит восстановление">
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'send'])</span>
                            <span>Код приходит менеджеру в Telegram — без звонков и ожидания</span>
                        </li>
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock'])</span>
                            <span>Новый пароль задаёте сами</span>
                        </li>
                        <li>
                            <span class="tm-auth-points__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'shield-check'])</span>
                            <span>Заказы и избранное остаются на месте</span>
                        </li>
                    </ul>
                </aside>

                <section class="tm-auth-card tm-bezel tm-bezel--soft tm-reveal" aria-label="Восстановление пароля">
                    <div class="tm-bezel__inner">
                        <div class="tm-auth-card__head">
                            <h2>Восстановление пароля</h2>
                            <p>Укажите телефон, к которому привязан аккаунт T-MARKET.</p>
                        </div>

                        <div data-recover-step="1">
                            <div class="tm-recover-steps" aria-hidden="true">
                                <span class="is-active"><i>1</i> Телефон</span>
                                <em></em>
                                <span><i>2</i> Новый пароль</span>
                            </div>

                            <form class="tm-auth-form" data-recover-request-form novalidate>
                                <div class="tm-field" data-field="phone">
                                    <label for="recoverPhone">Номер телефона</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'phone', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon"
                                               type="tel"
                                               id="recoverPhone"
                                               name="phone"
                                               placeholder="+996 (700) 00-00-01"
                                               autocomplete="tel"
                                               inputmode="tel"
                                               data-phone-mask
                                               required>
                                    </div>
                                    <p class="tm-field-error" id="recoverPhoneError" role="alert" hidden></p>
                                </div>

                                <div class="tm-note tm-recover-note">
                                    @include('Partials.icon', ['name' => 'info'])
                                    <span>Код подтверждения отправим менеджеру в Telegram — он передаст его вам после проверки номера. Если номер не привязан к аккаунту, напишите в <a href="{{ url('/support') }}">поддержку</a>.</span>
                                </div>

                                <div class="tm-note tm-note--error tm-auth-form-error" data-form-error role="alert" hidden>
                                    @include('Partials.icon', ['name' => 'alert-circle'])
                                    <span data-form-error-text></span>
                                </div>

                                <button type="submit"
                                        class="tm-btn tm-btn--primary tm-auth-submit"
                                        data-submit-button
                                        data-loading-label="Отправляем…">
                                    <span class="tm-btn__spinner" aria-hidden="true"></span>
                                    <span class="tm-btn__label">Получить код</span>
                                    <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                                </button>
                            </form>

                            <p class="tm-auth-switch">Вспомнили пароль? <a href="{{ url('/login') }}">Войти</a></p>
                        </div>

                        <div data-recover-step="2" hidden>
                            <div class="tm-recover-steps" aria-hidden="true">
                                <span class="is-active"><i>1</i> Телефон</span>
                                <em></em>
                                <span class="is-active"><i>2</i> Новый пароль</span>
                            </div>

                            <div class="tm-note tm-recover-note">
                                @include('Partials.icon', ['name' => 'send'])
                                <span data-recover-phone-note>Код подтверждения отправлен менеджеру в Telegram.</span>
                            </div>

                            <form class="tm-auth-form" data-recover-confirm-form novalidate>
                                <input type="hidden" name="phone" value="" data-recover-phone-input>

                                <div class="tm-field" data-field="code">
                                    <label for="recoverCode">Код из Telegram <span class="tm-field-hint">4 цифры</span></label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon"
                                               type="text"
                                               id="recoverCode"
                                               name="code"
                                               placeholder="Например, 4821"
                                               inputmode="numeric"
                                               maxlength="4"
                                               autocomplete="one-time-code"
                                               required>
                                    </div>
                                    <p class="tm-field-error" id="recoverCodeError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="password">
                                    <div class="tm-auth-label-row">
                                        <label for="recoverPassword">Новый пароль</label>
                                        <span class="tm-field-hint">Минимум 6 символов</span>
                                    </div>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon tm-input--password"
                                               type="password"
                                               id="recoverPassword"
                                               name="password"
                                               placeholder="Придумайте новый пароль"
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
                                    <p class="tm-field-error" id="recoverPasswordError" role="alert" hidden></p>
                                </div>

                                <div class="tm-field" data-field="password_confirmation">
                                    <label for="recoverPasswordConfirm">Повторите новый пароль</label>
                                    <div class="tm-input-wrap">
                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'lock', 'size' => 18])</span>
                                        <input class="tm-input tm-input--icon tm-input--password"
                                               type="password"
                                               id="recoverPasswordConfirm"
                                               name="password_confirmation"
                                               placeholder="Ещё раз"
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
                                    <p class="tm-field-error" id="recoverPasswordConfirmError" role="alert" hidden></p>
                                </div>

                                <div class="tm-note tm-note--error tm-auth-form-error" data-form-error role="alert" hidden>
                                    @include('Partials.icon', ['name' => 'alert-circle'])
                                    <span data-form-error-text></span>
                                </div>

                                <button type="submit"
                                        class="tm-btn tm-btn--primary tm-auth-submit"
                                        data-submit-button
                                        data-loading-label="Сохраняем пароль…">
                                    <span class="tm-btn__spinner" aria-hidden="true"></span>
                                    <span class="tm-btn__label">Сохранить новый пароль</span>
                                    <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                                </button>
                            </form>

                            <p class="tm-auth-switch">
                                <button type="button" class="tm-auth-back" data-recover-back>← Изменить номер</button>
                            </p>
                        </div>

                        <div data-recover-success hidden>
                            <div class="tm-recover-success">
                                <span class="tm-success-icon" aria-hidden="true">@include('Partials.icon', ['name' => 'check-circle', 'size' => 24])</span>
                                <h3>Пароль изменён</h3>
                                <p>Теперь войдите в личный кабинет с новым паролем.</p>
                                <a href="{{ url('/login') }}" class="tm-btn tm-btn--primary tm-btn--wide">
                                    Войти
                                    <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/tmarket-redesign.js') }}?v=20261230a" defer></script>
    <script src="{{ asset('js/tmarket-auth.js') }}?v=20261231a" defer></script>
@endsection
