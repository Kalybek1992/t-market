@php
    $cabinetUser = \App\Project\Models\BuyerUsers::$user ?? ($user ?? null);
    $hasCabinetUser = is_object($cabinetUser) && (int) ($cabinetUser->id ?? 0) > 0;
@endphp

@if(!$hasCabinetUser)
    {{ $slot }}
@else
    @php
        $cabinetActive = $active ?? 'orders';
        $cabinetUserId = (int) $cabinetUser->id;
        $cabinetName = trim((string) ($cabinetUser->name ?? ''));
        $cabinetPhone = trim((string) ($cabinetUser->phone ?? ''));
        $cabinetNameDisplay = $cabinetName !== ''
            ? $cabinetName
            : ($cabinetPhone !== '' && function_exists('format_display_phone')
                ? format_display_phone($cabinetPhone)
                : 'Покупатель');
        $cabinetInitialSource = $cabinetName !== '' ? $cabinetName : ($cabinetPhone !== '' ? $cabinetPhone : 'T');
        $cabinetInitial = mb_strtoupper(mb_substr($cabinetInitialSource, 0, 1)) ?: 'T';

        $cabinetOrdersCount = 0;
        try {
            $cabinetOrdersRows = \App\Project\LogicPdoModel\OrdersLM::getProductsOrder($cabinetUserId, 100);
            $cabinetOrdersRows = is_array($cabinetOrdersRows) ? $cabinetOrdersRows : (array) $cabinetOrdersRows;
            $cabinetOrdersCount = count(group_user_orders($cabinetOrdersRows));
        } catch (\Throwable $e) {
            $cabinetOrdersCount = 0;
        }

        $cabinetUnreadCount = function_exists('notifications_unread_count')
            ? notifications_unread_count($cabinetUserId)
            : 0;
        $cabinetCartQuantity = (int) ($basket_quantity ?? 0);
        $cabinetFavoritesCount = (int) ($favorites_count ?? (isset($favorites) ? count($favorites) : 0));

        $cabinetMenuItems = [
            [
                'key' => 'orders',
                'label' => 'Заказы',
                'url' => url('/profile'),
                'icon' => 'package',
                'badge' => $cabinetOrdersCount > 0 ? (string) $cabinetOrdersCount : null,
            ],
            [
                'key' => 'notifications',
                'label' => 'Уведомления',
                'url' => url('/notifications'),
                'icon' => 'bell',
                'badge' => $cabinetUnreadCount > 0 ? (string) $cabinetUnreadCount : null,
            ],
            [
                'key' => 'cart',
                'label' => 'Корзина',
                'url' => url('/cart'),
                'icon' => 'cart',
                'badge' => $cabinetCartQuantity > 0 ? (string) $cabinetCartQuantity : null,
            ],
            [
                'key' => 'favorites',
                'label' => 'Избранное',
                'url' => url('/favorites'),
                'icon' => 'heart',
                'badge' => $cabinetFavoritesCount > 0 ? (string) $cabinetFavoritesCount : null,
            ],
            [
                'key' => 'support',
                'label' => 'Поддержка',
                'url' => url('/support'),
                'icon' => 'support',
                'badge' => null,
            ],
            [
                'key' => 'settings',
                'label' => 'Настройки',
                'url' => url('/profile/settings'),
                'icon' => 'user',
                'badge' => null,
            ],
        ];
    @endphp

    <section class="tm-cabinet-head" aria-label="Личный кабинет">
        <div class="tm-cabinet-head__identity">
            <span class="tm-avatar tm-cabinet-avatar" aria-hidden="true">{{ $cabinetInitial }}</span>
            <span class="tm-cabinet-head__text">
                <span class="tm-cabinet-head__name" data-profile-value="name">{{ $cabinetNameDisplay }}</span>
                <span class="tm-cabinet-head__label">Личный кабинет</span>
            </span>
        </div>

        <div class="tm-profile-mobile-menu-wrap">
            <button type="button"
                    class="tm-profile-menu-toggle"
                    data-profile-menu-toggle
                    aria-expanded="false"
                    aria-controls="tmProfileMenuMobile"
                    aria-label="Меню личного кабинета">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/>
                    <rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/>
                    <rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/>
                    <rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>
                </svg>
            </button>
            <nav class="tm-profile-menu-dropdown" id="tmProfileMenuMobile" aria-label="Меню личного кабинета" hidden>
                @foreach($cabinetMenuItems as $menuItem)
                    @php $isActive = $cabinetActive === $menuItem['key']; @endphp
                    <a class="tm-profile-menu__item{{ $isActive ? ' is-active' : '' }}"
                       href="{{ $menuItem['url'] }}"
                       data-cabinet-tab="{{ $menuItem['key'] }}"
                       @if($isActive) aria-current="page" @endif>
                        <span class="tm-profile-menu__icon">@include('Partials.icon', ['name' => $menuItem['icon']])</span>
                        <span class="tm-profile-menu__label">{{ $menuItem['label'] }}</span>
                        <span class="tm-profile-menu__badge" data-cabinet-badge="{{ $menuItem['key'] }}" @if($menuItem['badge'] === null) hidden @endif>{{ $menuItem['badge'] ?? '0' }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <div class="tm-profile-shell">
        <aside class="tm-profile-menu tm-reveal" aria-label="Меню личного кабинета">
            <div class="tm-profile-menu__title">Мой аккаунт</div>
            <nav class="tm-profile-menu__nav" aria-label="Разделы личного кабинета">
                @foreach($cabinetMenuItems as $menuItem)
                    @php $isActive = $cabinetActive === $menuItem['key']; @endphp
                    <a class="tm-profile-menu__item{{ $isActive ? ' is-active' : '' }}"
                       href="{{ $menuItem['url'] }}"
                       data-cabinet-tab="{{ $menuItem['key'] }}"
                       @if($isActive) aria-current="page" @endif>
                        <span class="tm-profile-menu__icon">@include('Partials.icon', ['name' => $menuItem['icon']])</span>
                        <span class="tm-profile-menu__label">{{ $menuItem['label'] }}</span>
                        <span class="tm-profile-menu__badge" data-cabinet-badge="{{ $menuItem['key'] }}" @if($menuItem['badge'] === null) hidden @endif>{{ $menuItem['badge'] ?? '0' }}</span>
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="tm-profile-content">
            {{ $slot }}
        </div>
    </div>
@endif
