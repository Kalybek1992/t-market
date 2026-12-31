<div class="tm-cabinet-panel tm-page-notifications" data-cabinet-panel="notifications" data-unread-count="{{ (int) $unreadCount }}" @if(($activeTab ?? 'orders') !== 'notifications') hidden @endif>
                        <header class="tm-page-head tm-reveal">
                            <div>
                                @if(($activeTab ?? 'orders') === 'notifications')
                                    <h1 class="tm-display">Уведомления</h1>
                                @else
                                    <h2 class="tm-display">Уведомления</h2>
                                @endif
                                <p class="tm-lead">Статусы доставки, выгодные предложения и важные события ваших заказов — всё собрано в одном месте.</p>
                            </div>
                            <div class="tm-page-head__actions">
                                <button type="button"
                                        class="tm-btn tm-btn--secondary"
                                        data-push-toggle
                                        aria-pressed="false"
                                        hidden>
                                    @include('Partials.icon', ['name' => 'bell', 'size' => 16])
                                    <span class="tm-btn__label" data-push-label>Включить уведомления</span>
                                </button>
                                <button type="button"
                                        class="tm-btn tm-btn--secondary"
                                        data-notifications-read-all
                                        @if($unreadCount === 0) disabled @endif>
                                    <span class="tm-btn__spinner" aria-hidden="true"></span>
                                    @include('Partials.icon', ['name' => 'check', 'size' => 16])
                                    <span class="tm-btn__label" data-read-all-label>{{ $unreadCount > 0 ? 'Прочитать все' : 'Все прочитано' }}</span>
                                </button>
                            </div>
                        </header>
            
                        @if(count($notifications) > 0)
                            <div class="tm-notifications-layout">
                                <div class="tm-notifications-main">
                                    <article class="tm-bezel tm-bezel--soft tm-reveal">
                                        <div class="tm-bezel__inner">
                                            <div class="tm-notifications-toolbar">
                                                <div class="tm-filter-row" role="group" aria-label="Фильтр уведомлений">
                                                    @foreach($filters as $filterKey => $filterLabel)
                                                        <a
                                                                class="tm-filter"
                                                                data-notification-filter="{{ $filterKey }}"
                                                                href="{{ $filterKey === 'all' ? url('/notifications') : url('/notifications') . '?' . http_build_query(['type' => $filterKey]) }}"
                                                                @if(($notificationFilter ?? 'all') === $filterKey) aria-current="page" @endif>
                                                            {{ $filterLabel }}
                                                            <span class="tm-filter__count">{{ $counts[$filterKey] ?? 0 }}</span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                                <p class="tm-notifications-unread" data-unread-summary @if($unreadCount === 0) hidden @endif>
                                                    Непрочитанных: <b data-unread-total>{{ $unreadCount }}</b>
                                                </p>
                                            </div>
            
                                            <div class="tm-notification-list" data-notification-list>
                                                @foreach($notifications as $notification)
                                                    @php
                                                        $isUnread = !$notification->is_read;
                                                        $actionUrl = $notification->action_url !== '' ? $notification->action_url : url('/notifications');
                                                    @endphp
                                                    <a href="{{ $actionUrl }}"
                                                       class="tm-notification{{ $isUnread ? ' is-unread' : '' }}"
                                                       data-notification
                                                       data-notification-id="{{ $notification->id }}"
                                                       data-notification-category="{{ $notification->category }}"
                                                       data-notification-unread="{{ $isUnread ? '1' : '0' }}">
                                                        <span class="tm-notification__icon tm-notification__icon--{{ $notification->tone }}" aria-hidden="true">
                                                            @include('Partials.icon', ['name' => $notification->icon, 'size' => 22])
                                                        </span>
                                                        <span class="tm-notification__content">
                                                            <span class="tm-notification__head">
                                                                <span class="tm-notification__title">{{ $notification->title }}</span>
                                                                <span class="tm-notification__date">{{ $notification->date_label }}</span>
                                                            </span>
                                                            <span class="tm-notification__text">{{ $notification->body }}</span>
                                                            <span class="tm-notification__foot">
                                                                <span class="tm-notification__badge tm-notification__badge--{{ $notification->category }}">{{ $notification->label }}</span>
                                                                @if($notification->action_label !== '')
                                                                    <span class="tm-notification__action">
                                                                        {{ $notification->action_label }}
                                                                        @include('Partials.icon', ['name' => 'arrow-right', 'size' => 14])
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        </span>
                                                        @if($notification->image_url !== '')
                                                            <img class="tm-notification__thumb" src="{{ $notification->image_url }}" alt="" width="64" height="64" loading="lazy">
                                                        @endif
                                                        <span class="tm-notification__dot" aria-hidden="true"></span>
                                                    </a>
                                                @endforeach
                                            </div>
                                            @include('User.cabinet.pagination', [
                                                'paginator' => $notificationsPaginator ?? null,
                                                'paginationLabel' => 'Страницы уведомлений',
                                            ])
            
                                        </div>
                                    </article>
                                </div>
            
                                <aside class="tm-notifications-side" aria-label="Сводка уведомлений">
                                    <article class="tm-bezel tm-bezel--accent tm-reveal">
                                        <div class="tm-bezel__inner">
                                            <div class="tm-panel-head">
                                                <div>
                                                    <h2>Сводка</h2>
                                                    <p>Ваши уведомления</p>
                                                </div>
                                            </div>
                                            <div class="tm-notification-summary">
                                                <div class="tm-notification-summary__main">
                                                    <span class="tm-notification-summary__number" data-unread-total-big>{{ $unreadCount }}</span>
                                                    <span class="tm-notification-summary__label">непрочитанных<br>из {{ $counts['all'] }}</span>
                                                </div>
                                                <div class="tm-notification-stats">
                                                    <div><span>Заказы</span><b>{{ $counts['order'] }}</b></div>
                                                    <div><span>Предложения</span><b>{{ $counts['promo'] }}</b></div>
                                                    <div><span>Система</span><b>{{ $counts['system'] }}</b></div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
            
                                    <article class="tm-bezel tm-reveal">
                                        <div class="tm-bezel__inner">
                                            <div class="tm-panel-head">
                                                <div>
                                                    <h2>Что приходит в уведомления</h2>
                                                    <p>Коротко о важном</p>
                                                </div>
                                            </div>
                                            <ul class="tm-notification-info">
                                                <li>
                                                    <span class="tm-notification-info__icon tm-notification-info__icon--success" aria-hidden="true">@include('Partials.icon', ['name' => 'package', 'size' => 18])</span>
                                                    <span><b>Заказы в пункте выдачи</b> — сообщим, когда заказ прибудет в пункт выдачи, и напомним его забрать.</span>
                                                </li>
                                                <li>
                                                    <span class="tm-notification-info__icon tm-notification-info__icon--warning" aria-hidden="true">@include('Partials.icon', ['name' => 'alert-triangle', 'size' => 18])</span>
                                                    <span><b>Статусы и задержки</b> — расскажем, если заказ задерживается в пути или что-то пошло не так.</span>
                                                </li>
                                                <li>
                                                    <span class="tm-notification-info__icon tm-notification-info__icon--promo" aria-hidden="true">@include('Partials.icon', ['name' => 'tag', 'size' => 18])</span>
                                                    <span><b>Выгодные предложения</b> — скидки, акции и бесплатная доставка.</span>
                                                </li>
                                            </ul>
                                            <nav class="tm-action-list" aria-label="Быстрые ссылки">
                                                <a href="{{ url('/profile') }}" class="tm-action-row">
                                                    <span class="tm-action-row__label">
                                                        <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'package'])</span>
                                                        Мои заказы
                                                    </span>
                                                    <span class="tm-action-row__side">
                                                        @include('Partials.icon', ['name' => 'chevron-right'])
                                                    </span>
                                                </a>
                                                <a href="{{ url('/catalog') }}" class="tm-action-row">
                                                    <span class="tm-action-row__label">
                                                        <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'cart'])</span>
                                                        Каталог товаров
                                                    </span>
                                                    <span class="tm-action-row__side">
                                                        @include('Partials.icon', ['name' => 'chevron-right'])
                                                    </span>
                                                </a>
                                                <a href="{{ url('/support') }}" class="tm-action-row">
                                                    <span class="tm-action-row__label">
                                                        <span class="tm-action-row__icon">@include('Partials.icon', ['name' => 'support'])</span>
                                                        Поддержка
                                                    </span>
                                                    <span class="tm-action-row__side">
                                                        @include('Partials.icon', ['name' => 'chevron-right'])
                                                    </span>
                                                </a>
                                            </nav>
                                        </div>
                                    </article>
                                </aside>
                            </div>
                        @else
                            <div class="tm-bezel tm-bezel--soft tm-reveal">
                                <div class="tm-bezel__inner">
                                    <div class="tm-empty">
                                        <span class="tm-empty__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'bell', 'size' => 24])</span>
                                        @if(($counts['all'] ?? 0) > 0)
                                            <h3>В этой категории пока пусто</h3>
                                            <p>Выберите все уведомления или другой раздел.</p>
                                            <a href="{{ url('/notifications') }}" class="tm-btn tm-btn--secondary">Показать все уведомления</a>
                                        @else
                                            <h3>Уведомлений пока нет</h3>
                                            <p>Здесь появятся статусы доставки, сообщения о задержках и выгодные предложения T-MARKET.</p>
                                            <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--primary">Перейти в каталог</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
</div>
