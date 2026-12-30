<!-- Orders dialogs -->
        @if($pickupPoints)
            <dialog class="tm-dialog tm-dialog--pickup-map" id="tmPickupMapDialog" aria-labelledby="tmPickupMapTitle">
                <div class="tm-dialog__surface">
                    <div class="tm-dialog__head">
                        <div>
                            <h2 id="tmPickupMapTitle">Пункт выдачи на карте</h2>
                        </div>
                        <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                            @include('Partials.icon', ['name' => 'close'])
                        </button>
                    </div>
                    <div class="tm-dialog__body">
                        <div class="tm-pickup-map__point" data-pickup-map-info>
                            <strong data-pickup-map-name></strong>
                            <span data-pickup-map-address></span>
                            <span data-pickup-map-hours></span>
                        </div>
                        <div class="tm-pickup-map__canvas" id="tmPickupMapCanvas" role="application" aria-label="Карта пунктов выдачи"></div>
                        <p class="tm-field-hint">Демонстрационные пункты выдачи по районам. Нажмите на маркер, чтобы увидеть название, район, адрес и часы работы.</p>
                    </div>
                    <div class="tm-dialog__foot">
                        <button type="button" class="tm-btn tm-btn--secondary" data-dialog-close>Закрыть</button>
                    </div>
                </div>
            </dialog>
            <script type="application/json" id="tmPickupPointsData">@json($pickupPoints, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)</script>
        @endif

        <dialog class="tm-dialog tm-dialog--compact tm-review-dialog" id="tmReviewDialog" aria-labelledby="tmReviewDialogTitle">
            <form class="tm-dialog__surface" id="tmReviewForm" method="dialog" novalidate>
                <div class="tm-dialog__head">
                    <div>
                        <h2 id="tmReviewDialogTitle">Оставить отзыв</h2>
                        <p class="tm-review-dialog__product" data-review-product-name></p>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <input type="hidden" id="tmReviewProductId" name="product_id" value="">
                    <input type="hidden" id="tmReviewOrderId" name="order_id" value="">
                    <input type="hidden" id="tmReviewOrderAnchor" name="order_anchor" value="">

                    <div class="tm-field">
                        <span class="tm-field-label" id="tmReviewRatingLabel">Ваша оценка</span>
                        <div class="tm-review-stars" role="radiogroup" aria-labelledby="tmReviewRatingLabel" data-review-stars>
                            @for($starValue = 1; $starValue <= 5; $starValue++)
                                <label class="tm-review-star" data-star-value="{{ $starValue }}">
                                    <input type="radio"
                                           name="rating"
                                           value="{{ $starValue }}"
                                           class="tm-review-star__input"
                                           aria-label="{{ $starValue }} из 5">
                                    <img src="/icon/star-rotten.svg" alt="" width="32" height="32" data-star-img="{{ $starValue }}">
                                </label>
                            @endfor
                        </div>
                        <p class="tm-field-error" id="tmReviewRatingError" data-review-rating-error role="alert" hidden></p>
                    </div>

                    <div class="tm-field">
                        <label class="tm-field-label" for="tmReviewText">Комментарий</label>
                        <textarea class="tm-input tm-review-textarea"
                                  id="tmReviewText"
                                  name="text"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Расскажите, как вам товар: качество, соответствие описанию, упаковка…"
                                  required></textarea>
                        <div class="tm-review-counter"><span data-review-counter>0</span> / 1000</div>
                        <p class="tm-field-error" id="tmReviewTextError" data-review-text-error role="alert" hidden></p>
                    </div>

                    <div class="tm-note tm-note--error tm-review-error" id="tmReviewError" role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span data-review-error-text></span>
                    </div>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Отмена</button>
                    <button type="submit" class="tm-btn tm-btn--primary" id="tmReviewSubmit">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" data-review-submit-label>Опубликовать отзыв</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </form>
        </dialog>

        <!-- Orders: cancel confirmation -->
        <dialog class="tm-dialog tm-dialog--compact" id="tmCancelOrderDialog" aria-labelledby="tmCancelOrderTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div>
                        <h2 id="tmCancelOrderTitle">Отменить заказ?</h2>
                        <p class="tm-review-dialog__product" data-cancel-order-subtitle></p>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Заказ будет отменён, товары вернутся на склад. Это действие нельзя отменить.</p>
                    <div class="tm-note tm-note--error" data-cancel-order-error role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span data-cancel-order-error-text></span>
                    </div>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Оставить заказ</button>
                    <button type="button" class="tm-btn tm-btn--danger" id="tmCancelOrderConfirm">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" data-cancel-order-label>Отменить заказ</span>
                    </button>
                </div>
            </div>
        </dialog>

        <!-- Orders: repeat result -->
        <dialog class="tm-dialog tm-dialog--compact" id="tmOrderRepeatDialog" aria-labelledby="tmOrderRepeatTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div>
                        <h2 id="tmOrderRepeatTitle">Повторить заказ</h2>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead" data-repeat-order-message></p>
                    <ul class="tm-order-repeat-list" data-repeat-order-list hidden></ul>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Закрыть</button>
                    <a href="{{ url('/cart') }}" class="tm-btn tm-btn--primary" data-repeat-order-cart-link hidden>
                        Перейти в корзину
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </a>
                </div>
            </div>
        </dialog>

<!-- Cart dialogs -->
        <!-- Подтверждение очистки корзины -->
        <dialog class="tm-dialog tm-dialog--compact" id="clearCartDialog" aria-labelledby="clearCartTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <h2 id="clearCartTitle">Очистить корзину?</h2>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Все товары будут удалены из корзины. Это действие нельзя отменить.</p>
                </div>
                <div class="tm-dialog__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Отмена</button>
                    <button type="button" class="tm-btn tm-btn--danger" id="confirmClearCartBtn">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" data-clear-label>Очистить</span>
                    </button>
                </div>
            </div>
        </dialog>

        <!-- Успешное оформление заказа -->
        <dialog class="tm-dialog tm-dialog--compact" id="successModal" aria-labelledby="successModalLabel">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div class="tm-success-head">
                        <span class="tm-success-icon" aria-hidden="true">
                            @include('Partials.icon', ['name' => 'check-circle', 'size' => 24])
                        </span>
                        <h2 id="successModalLabel">Заказ оформлен</h2>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <p class="tm-dialog__lead">Ваш заказ успешно оформлен! Мы свяжемся с вами по указанному телефону, чтобы уточнить детали доставки.</p>
                    <div class="tm-dialog__summary">
                        <span>Статус заказа</span>
                        <strong>Заказ в обработке</strong>
                    </div>
                    <p class="tm-dialog__lead">Статус и детали появятся в разделе «Мои заказы».</p>
                </div>
                <div class="tm-dialog__foot">
                    <a href="{{ url('/') }}" class="tm-btn tm-btn--ghost">На главную</a>
                    <a href="{{ url('/orders') }}" class="tm-btn tm-btn--primary">
                        Мои заказы
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </a>
                </div>
            </div>
        </dialog>

    @if($isAuthed)
        <dialog class="tm-dialog tm-dialog--compact tm-cart-confirm-dialog" id="cartConfirmDialog" aria-labelledby="cartConfirmTitle">
            <div class="tm-dialog__surface">
                <div class="tm-dialog__head">
                    <div>
                        <h2 id="cartConfirmTitle">Подтвердите заказ</h2>
                        <p class="tm-cart-confirm__sub">Проверьте получателя, состав и сумму перед оформлением.</p>
                    </div>
                    <button type="button" class="tm-icon-btn" data-dialog-close aria-label="Закрыть">
                        @include('Partials.icon', ['name' => 'close'])
                    </button>
                </div>
                <div class="tm-dialog__body">
                    <div class="tm-cart-confirm__section">
                        <div class="tm-cart-confirm__section-head">
                            <span class="tm-cart-confirm__label">Получатель</span>
                            <a href="{{ url('/profile/settings') }}" class="tm-cart-recipient__edit">Изменить в настройках</a>
                        </div>
                        <dl class="tm-cart-confirm__recipient">
                            <div>
                                <dt>Имя</dt>
                                <dd>{{ $recipientName !== '' ? $recipientName : 'Не указано' }}</dd>
                            </div>
                            <div>
                                <dt>Телефон</dt>
                                <dd>{{ $recipientPhone !== '' ? $recipientPhone : 'Не указан' }}</dd>
                            </div>
                            <div>
                                <dt>Адрес</dt>
                                <dd>{{ $recipientAddress !== '' ? $recipientAddress : 'Не указан' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="tm-cart-confirm__section">
                        <span class="tm-cart-confirm__label">Пункт выдачи</span>
                        <p class="tm-cart-confirm__pickup">Подберёт менеджер по вашему адресу</p>
                    </div>

                    <div class="tm-cart-confirm__section">
                        <span class="tm-cart-confirm__label">Состав заказа</span>
                        <ul class="tm-cart-confirm__items">
                            @foreach($products as $product)
                                <li class="tm-cart-confirm__item" data-confirm-item="{{ $product->id }}">
                                    <span class="tm-cart-confirm__item-name">{{ $product->name }}</span>
                                    <span class="tm-cart-confirm__item-qty" data-confirm-qty>{{ $product->quantity }} шт.</span>
                                    <span class="tm-cart-confirm__item-price" data-confirm-price>{{ number_format($product->price * $product->quantity, 0, ',', ' ') }} KGS</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="tm-cart-confirm__section tm-cart-confirm__totals">
                        <dl class="tm-summary-list">
                            <div>
                                <dt>Товары <span data-confirm-count>{{ $products_count }} шт.</span></dt>
                                <dd data-confirm-subtotal>{{ number_format($total_amount, 0, ',', ' ') }} KGS</dd>
                            </div>
                            <div class="tm-summary-total">
                                <dt>К оплате</dt>
                                <dd data-confirm-total>{{ number_format($total_amount + $deliveryCost, 0, ',', ' ') }} KGS</dd>
                            </div>
                        </dl>
                        <p class="tm-cart-confirm__note">Оплата после обработки заказа. Стоимость доставки и условия получения подтвердит менеджер.</p>
                    </div>

                    <div class="tm-note tm-note--error tm-cart-confirm__error" id="cartConfirmError" role="alert" hidden>
                        @include('Partials.icon', ['name' => 'alert-circle'])
                        <span id="cartConfirmErrorText"></span>
                    </div>
                </div>
                <div class="tm-dialog__foot tm-cart-confirm__foot">
                    <button type="button" class="tm-btn tm-btn--ghost" data-dialog-close>Вернуться в корзину</button>
                    <button type="button" class="tm-btn tm-btn--primary" id="confirmOrderButton">
                        <span class="tm-btn__spinner" aria-hidden="true"></span>
                        <span class="tm-btn__label" id="confirmOrderButtonLabel">Подтвердить заказ</span>
                        <span class="tm-btn__icon">@include('Partials.icon', ['name' => 'arrow-right', 'size' => 15])</span>
                    </button>
                </div>
            </div>
        </dialog>
    @endif

<!-- Settings dialogs -->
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
                            <select class="tm-input tm-input--select"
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
                            <select class="tm-input tm-input--select"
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
