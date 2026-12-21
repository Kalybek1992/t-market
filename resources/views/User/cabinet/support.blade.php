<div class="tm-cabinet-panel tm-page-support" data-cabinet-panel="support" @if(($activeTab ?? 'orders') !== 'support') hidden @endif>
        @php
            $formatSupportPhone = static function ($phone) {
                $digits = preg_replace('/\D+/', '', (string) $phone);
                if (str_starts_with($digits, '996') && strlen($digits) >= 12) {
                    $digits = substr($digits, -9);
                }
                if (str_starts_with($digits, '0') && strlen($digits) === 10) {
                    $digits = substr($digits, 1);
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
    
            $supportPhoneFormatted = $user_phone ? $formatSupportPhone($user_phone) : '';
        @endphp

                        <header class="tm-page-head tm-reveal">
                            <div>
                                <h1 class="tm-display">Поддержка покупателей</h1>
                                <p class="tm-lead">Поможем с заказом, доставкой или товаром. Опишите ситуацию — менеджер получит обращение в Telegram и свяжется с вами.</p>
                            </div>
                            <div class="tm-page-head__actions">
                                <span class="tm-support-status">
                                    <span class="tm-support-status__dot" aria-hidden="true"></span>
                                    Отвечаем в течение дня
                                </span>
                            </div>
                        </header>
            
                        <div class="tm-support-layout">
                            <div class="tm-support-main">
                                <article class="tm-bezel tm-bezel--soft tm-reveal">
                                    <div class="tm-bezel__inner tm-support-card">
                                        <div data-support-form-wrap>
                                            <div class="tm-panel-head">
                                                <div>
                                                    <h2>Опишите вопрос</h2>
                                                    <p>Сообщение сразу поступит менеджеру поддержки T-MARKET.</p>
                                                </div>
                                                <span class="tm-tag">Обращение</span>
                                            </div>
            
                                            @php
                                                $contextProduct = $supportContext['product'] ?? null;
                                                $contextOrder = $supportContext['order'] ?? null;
                                            @endphp
                                            @if($contextProduct || $contextOrder)
                                                <div class="tm-support-context" data-support-context>
                                                    <span class="tm-support-context__label">Вопрос по:</span>
                                                    @if($contextProduct)
                                                        <span class="tm-support-context__item">
                                                            @include('Partials.icon', ['name' => 'tag', 'size' => 14])
                                                            <span>Товар <b><a href="{{ url(product_path(['id' => $contextProduct->id, 'slug' => $contextProduct->slug ?? ''])) }}" target="_blank" rel="noopener">{{ $contextProduct->name }}</a></b></span>
                                                        </span>
                                                    @endif
                                                    @if($contextOrder)
                                                        <span class="tm-support-context__item">
                                                            @include('Partials.icon', ['name' => 'package', 'size' => 14])
                                                            <span>
                                                                Заказ <b>№ {{ $contextOrder->id }}</b>
                                                                @if($contextOrder->is_cart)
                                                                    <span class="tm-tag tm-order-detail__source">Из корзины</span>
                                                                @endif
                                                            </span>
                                                        </span>
                                                        <span class="tm-support-context__meta">
                                                            {{ $contextOrder->date_label }} · {{ $contextOrder->items_count }} {{ plural_ru($contextOrder->items_count, 'позиция', 'позиции', 'позиций') }} · {{ number_format((float) $contextOrder->total, 0, ',', ' ') }} KGS
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
            
                                            <form class="tm-support-form" id="supportForm" data-support-form novalidate>
                                                <input type="hidden" id="supportProductId" name="product_id" value="{{ $contextProduct->id ?? '' }}">
                                                <input type="hidden" id="supportOrderId" name="order_id" value="{{ $contextOrder->id ?? '' }}">
                                                <div class="tm-field" data-field="phone">
                                                    <div class="tm-support-label-row">
                                                        <label for="supportPhone">Номер телефона</label>
                                                        @if($user_phone)
                                                            <span class="tm-field-hint tm-support-profile-hint">
                                                                @include('Partials.icon', ['name' => 'user', 'size' => 12])
                                                                Из личного кабинета
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="tm-input-wrap">
                                                        <span class="tm-input-wrap__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'phone', 'size' => 18])</span>
                                                        <input class="tm-input tm-input--icon"
                                                               type="tel"
                                                               id="supportPhone"
                                                               name="phone"
                                                               value="{{ $supportPhoneFormatted }}"
                                                               placeholder="+996 (700) 00-00-01"
                                                               autocomplete="tel"
                                                               inputmode="tel"
                                                               @if($user_phone) readonly @endif
                                                               required>
                                                    </div>
                                                    <p class="tm-field-error" id="supportPhoneError" role="alert" hidden></p>
                                                </div>
            
                                                <div class="tm-support-topics-block">
                                                    <span class="tm-support-topics-label">Быстрая тема</span>
                                                    <div class="tm-support-topics" role="group" aria-label="Быстрая тема обращения">
                                                        <button type="button" class="tm-support-topic" data-support-topic="Здравствуйте! У меня вопрос по заказу: ">
                                                            @include('Partials.icon', ['name' => 'package', 'size' => 14])
                                                            Заказ
                                                        </button>
                                                        <button type="button" class="tm-support-topic" data-support-topic="Здравствуйте! Хочу уточнить по доставке: ">
                                                            @include('Partials.icon', ['name' => 'truck', 'size' => 14])
                                                            Доставка
                                                        </button>
                                                        <button type="button" class="tm-support-topic" data-support-topic="Здравствуйте! Подскажите, пожалуйста, по возврату или обмену товара: ">
                                                            @include('Partials.icon', ['name' => 'refresh', 'size' => 14])
                                                            Возврат
                                                        </button>
                                                        <button type="button" class="tm-support-topic" data-support-topic="Здравствуйте! У меня вопрос о товаре: ">
                                                            @include('Partials.icon', ['name' => 'tag', 'size' => 14])
                                                            Товар
                                                        </button>
                                                    </div>
                                                </div>
            
                                                <div class="tm-field" data-field="message">
                                                    <div class="tm-support-label-row">
                                                        <label for="supportMessage">Сообщение</label>
                                                        <span class="tm-field-hint">До 250 символов</span>
                                                    </div>
                                                    <textarea class="tm-support-textarea"
                                                              id="supportMessage"
                                                              name="message"
                                                              rows="5"
                                                              maxlength="250"
                                                              placeholder="Например: заказ № 8 задерживается, подскажите, когда ожидать доставку…"
                                                              required>{{ $supportContext['prefill'] ?? '' }}</textarea>
                                                    <div class="tm-support-counter-row">
                                                        <p class="tm-field-error" id="supportMessageError" role="alert" hidden></p>
                                                        <span class="tm-support-counter" id="charCount" data-support-counter>0 / 250</span>
                                                    </div>
                                                </div>
            
                                                <div class="tm-note tm-note--error tm-support-form-error" data-support-form-error role="alert" hidden>
                                                    @include('Partials.icon', ['name' => 'alert-circle'])
                                                    <span data-support-form-error-text></span>
                                                </div>
            
                                                <div class="tm-support-actions">
                                                    <p class="tm-support-actions__note">
                                                        @include('Partials.icon', ['name' => 'clock', 'size' => 15])
                                                        Обычно отвечаем в течение дня в рабочее время.
                                                    </p>
                                                    <button type="submit" class="tm-btn tm-btn--primary tm-support-submit" id="supportSubmit">
                                                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                                                        <span class="tm-btn__label" data-submit-label>Отправить сообщение</span>
                                                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'send', 'size' => 15])</span>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
            
                                        <div class="tm-support-success" data-support-success hidden>
                                            <span class="tm-support-success__icon" aria-hidden="true">
                                                @include('Partials.icon', ['name' => 'check-circle', 'size' => 28])
                                            </span>
                                            <span class="tm-tag">Обращение отправлено</span>
                                            <h3>Спасибо, сообщение у нас!</h3>
                                            <p>
                                                Менеджер поддержки уже получил ваше обращение и свяжется с вами по номеру
                                                <span class="tm-support-success__phone" data-support-success-phone>{{ $supportPhoneFormatted ?: '+996 …' }}</span>.
                                                Обычно отвечаем в течение дня в рабочее время.
                                            </p>
                                            <div class="tm-support-success__actions">
                                                <button type="button" class="tm-btn tm-btn--secondary" data-support-reset>
                                                    @include('Partials.icon', ['name' => 'edit', 'size' => 15])
                                                    Написать ещё
                                                </button>
                                                <a href="{{ url('/orders') }}" class="tm-btn tm-btn--ghost">
                                                    @include('Partials.icon', ['name' => 'package', 'size' => 15])
                                                    Мои заказы
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
            
                            <aside class="tm-support-side" aria-label="Способы связи с поддержкой">
                                <article class="tm-bezel tm-bezel--accent tm-reveal">
                                    <div class="tm-bezel__inner">
                                        <div class="tm-panel-head">
                                            <div>
                                                <h2>Быстрее всего — в Telegram</h2>
                                                <p>Ответим в рабочее время</p>
                                            </div>
                                            <span class="tm-tag">Онлайн</span>
                                        </div>
                                        <p class="tm-support-telegram-text">Напишите менеджеру T-MARKET напрямую: поможем с заказом, доставкой, оплатой и возвратом.</p>
                                        <a href="https://t.me/Kali6789" target="_blank" rel="noopener" class="tm-btn tm-btn--primary tm-btn--wide tm-support-telegram-btn">
                                            @include('Partials.icon', ['name' => 'send', 'size' => 17])
                                            Написать в Telegram
                                            <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                                        </a>
                                        <div class="tm-support-direct-phone">
                                            <span class="tm-support-direct-phone__icon" aria-hidden="true">
                                                @include('Partials.icon', ['name' => 'phone', 'size' => 19])
                                            </span>
                                            <span>
                                                <small>Телефон поддержки</small>
                                                <a href="tel:+996558558899">+996 (558) 558-899</a>
                                            </span>
                                        </div>
                                    </div>
                                </article>
            
                                <article class="tm-bezel tm-reveal">
                                    <div class="tm-bezel__inner">
                                        <div class="tm-panel-head">
                                            <div>
                                                <h2>Другие способы связи</h2>
                                                <p>Почта и график работы</p>
                                            </div>
                                        </div>
            
                                        <nav class="tm-action-list tm-support-contact-list" aria-label="Контакты поддержки">
                                            <a href="tel:+996558558899" class="tm-action-row tm-support-contact-row">
                                                <span class="tm-action-row__label">
                                                    <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'phone'])</span>
                                                    <span class="tm-support-contact-row__text">
                                                        <b>Телефон</b>
                                                        <small>+996 (558) 558-899</small>
                                                    </span>
                                                </span>
                                                <span class="tm-action-row__side">@include('Partials.icon', ['name' => 'chevron-right'])</span>
                                            </a>
                                            <a href="mailto:uzakbaevaanar60@gmail.com" class="tm-action-row tm-support-contact-row">
                                                <span class="tm-action-row__label">
                                                    <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'mail'])</span>
                                                    <span class="tm-support-contact-row__text">
                                                        <b>Email</b>
                                                        <small>uzakbaevaanar60@gmail.com</small>
                                                    </span>
                                                </span>
                                                <span class="tm-action-row__side">@include('Partials.icon', ['name' => 'chevron-right'])</span>
                                            </a>
                                        </nav>
            
                                        <dl class="tm-info-list tm-support-hours">
                                            <div>
                                                <dt>График работы</dt>
                                                <dd>Пн–Сб, 09:00–20:00</dd>
                                            </div>
                                            <div>
                                                <dt>Среднее время ответа</dt>
                                                <dd><span class="tm-info-value--accent">В течение дня</span></dd>
                                            </div>
                                        </dl>
                                    </div>
                                </article>
                            </aside>
                        </div>
            
                        <article class="tm-bezel tm-bezel--soft tm-reveal tm-support-faq-card">
                            <div class="tm-bezel__inner">
                                <div class="tm-panel-head">
                                    <div>
                                        <h2>Частые вопросы</h2>
                                        <p>Короткие ответы на то, что спрашивают чаще всего</p>
                                    </div>
                                </div>
            
                                <div class="tm-support-faq-grid">
                                    <details class="tm-support-faq">
                                        <summary>
                                            <span>Где посмотреть статус заказа?</span>
                                            @include('Partials.icon', ['name' => 'chevron-down'])
                                        </summary>
                                        <p>Откройте раздел <a href="{{ url('/orders') }}">«Мои заказы»</a> — там видны статус, состав заказа и сумма к оплате. Когда статус изменится, мы также пришлём уведомление.</p>
                                    </details>
                                    <details class="tm-support-faq">
                                        <summary>
                                            <span>Заказ задерживается. Что делать?</span>
                                            @include('Partials.icon', ['name' => 'chevron-down'])
                                        </summary>
                                        <p>Проверьте <a href="{{ url('/notifications') }}">уведомления</a> — там может быть указана причина задержки. Если объяснения нет, напишите нам в Telegram или через форму на этой странице.</p>
                                    </details>
                                    <details class="tm-support-faq">
                                        <summary>
                                            <span>Можно ли изменить адрес или телефон?</span>
                                            @include('Partials.icon', ['name' => 'chevron-down'])
                                        </summary>
                                        <p>Контактные данные и адрес можно обновить в <a href="{{ url('/profile/settings') }}">настройках профиля</a>. Если заказ уже собран, напишите менеджеру — постараемся внести изменения до отправки заказа.</p>
                                    </details>
                                    <details class="tm-support-faq">
                                        <summary>
                                            <span>Что делать, если товар не подошёл?</span>
                                            @include('Partials.icon', ['name' => 'chevron-down'])
                                        </summary>
                                        <p>Опишите ситуацию в обращении и укажите номер заказа — менеджер подскажет порядок возврата или обмена с учётом состояния товара.</p>
                                    </details>
                                </div>
                            </div>
                        </article>
</div>
