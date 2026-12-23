@php
    $pmAnchorReviewsCount = count(product_reviews((int) ($product->id ?? 0)));
@endphp

<nav class="pm-anchor-nav" aria-label="Разделы товара">
    <a href="#pm-about" class="is-active">Описание</a>
    <a href="#pm-specs">Характеристики</a>
    <a href="#reviews-and-description-section">Отзывы @if($pmAnchorReviewsCount > 0)<small>{{ $pmAnchorReviewsCount }}</small>@endif</a>
    <a href="#pm-delivery">{{ config('tmarket.show_shops', false) ? 'Доставка и магазин' : 'Доставка' }}</a>
</nav>
