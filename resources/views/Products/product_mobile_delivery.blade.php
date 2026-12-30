@php
    $pmShowShops = (bool) config('tmarket.show_shops', false);
    $pmSeller = $pmShowShops ? shop_data((int) ($product->shop_id ?? 0)) : null;
@endphp

<section class="pm-section pm-delivery-section" id="pm-delivery" aria-labelledby="pm-delivery-title">
    <div class="pm-section__head">
        <h2 class="pm-section__title" id="pm-delivery-title">
            <span class="pm-section__icon" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7z"/><circle cx="7" cy="19" r="1.8"/><circle cx="17" cy="19" r="1.8"/></svg>
            </span>
            {{ $pmShowShops ? 'Доставка и магазин' : 'Доставка' }}
        </h2>
    </div>
    <div class="pm-info-list">
        <div class="pm-info-item">
            <span class="pm-info-item__icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/></svg>
            </span>
            <span><b>Доставка до пункта выдачи — {{ product_delivery_period_label($product) }}</b><small>Стоимость уточнит менеджер; заказ доставим до пункта выдачи.</small></span>
        </div>
        <div class="pm-info-item">
            <span class="pm-info-item__icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 5 6v5c0 4.4 3 8.2 7 9.5 4-1.3 7-5.1 7-9.5V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <span><b>Оплата после обработки заказа</b><small>После оформления менеджер позвонит и уточнит детали заказа.</small></span>
        </div>
    </div>
    @if($pmShowShops && $pmSeller)
        <a class="pm-shop-card" href="{{ url('/shops/' . $pmSeller['id']) }}">
            <span class="pm-shop-card__logo" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10v10h16V10M3 10l2-6h14l2 6M9 20v-6h6v6"/></svg>
            </span>
            <span>
                <span class="pm-shop-card__name">{{ $pmSeller['name'] }}</span>
                <span class="pm-shop-card__meta">Перейти в магазин</span>
            </span>
            <svg class="pm-shop-card__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
        </a>
    @endif
</section>
