<div class="tm-cabinet-panel tm-page-settings" data-cabinet-panel="settings" @if(($activeTab ?? 'orders') !== 'settings') hidden @endif>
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
</div>
