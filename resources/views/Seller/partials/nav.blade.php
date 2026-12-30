@php
    $sellerNavActive = $sellerNavActive ?? 'dashboard';
    $sellerUnread = \Illuminate\Support\Facades\DB::table('seller_notifications')
        ->where('seller_user_id', (int) (\App\Project\Models\BuyerUsers::$user->id ?? 0))
        ->where('is_read', 0)->count();
    $sellerNavItems = [
        ['dashboard', 'Обзор', route('seller.dashboard'), 'package'],
        ['orders', 'Заказы', route('seller.orders'), 'package'],
        ['products', 'Товары', route('seller.products.index'), 'tag'],
        ['analytics', 'Аналитика', route('seller.analytics'), 'tag'],
        ['promotions', 'Продвижение', route('seller.promotions'), 'megaphone'],
        ['banners', 'Баннеры', route('seller.banners.index'), 'image'],
        ['store', 'Магазин', route('seller.store.edit'), 'package'],
        ['notifications', 'Уведомления', route('seller.notifications'), 'bell'],
    ];
    $supportOperator = (bool) (\App\Project\Models\BuyerUsers::$user->support_operator ?? false);
    $supportUnread = 0;
    if ($supportOperator && \Illuminate\Support\Facades\Schema::hasTable('support_messages')) {
        $supportUnread = \App\Project\Services\SupportMessageCounters::forOperator();
        $sellerNavItems[] = ['support', 'Поддержка', route('seller.support'), 'bell'];
    }
@endphp
<nav class="tm-seller-nav" aria-label="Разделы панели продавца">
    @foreach($sellerNavItems as [$key, $label, $url, $icon])
        <a href="{{ $url }}" class="tm-seller-nav__item{{ $sellerNavActive === $key ? ' is-active' : '' }}" @if($sellerNavActive === $key) aria-current="page" @endif>
            @include('Partials.icon', ['name' => $icon, 'size' => 16])
            <span>{{ $label }}</span>
            @if($key === 'notifications' && $sellerUnread > 0)<span class="tm-seller-nav__badge">{{ $sellerUnread > 99 ? '99+' : $sellerUnread }}</span>@endif
            @if($key === 'support')<span class="tm-seller-nav__badge" data-support-operator-badge @if($supportUnread === 0) hidden @endif>{{ $supportUnread > 99 ? '99+' : $supportUnread }}</span>@endif
        </a>
    @endforeach
</nav>
