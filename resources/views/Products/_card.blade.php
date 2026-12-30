@php
    $decodedImages = json_decode($product->image_urls ?? '[]', true);
    if (!is_array($decodedImages) || count($decodedImages) === 0) {
        $decodedImages = ['/image/TestProductImg/product-test.png'];
    }
    $isFavorite = in_array((int) $product->id, $favorite_ids ?? [], true);
    $isInCart = in_array((int) $product->id, $cart_product_ids ?? [], true);
    $productUrl = product_path($product);
    $productRating = $product->rating ?? 0;
    $showShops = (bool) config('tmarket.show_shops', false);
    $shopData = $showShops ? shop_data((int) $product->shop_id) : null;
    $shopName = $shopData['name'] ?? '';
    $shopUrl = $shopData ? url('/shops/' . $shopData['id']) : '';
@endphp

<!-- Десктопная карточка -->
<div class="product-card">
    <div class="image-card">
        <button class="heart-btn {{ $isFavorite ? 'active' : '' }}" type="button" aria-label="Добавить в избранное" data-product-id="{{ $product->id }}">
            <img class="heart-img" src="{{ $isFavorite ? '/icon/pressed-heart.svg' : '/icon/unpressed-heart.svg' }}" alt="Избранное" width="24" height="24">
        </button>

        <a href="{{ $productUrl }}" class="image-slider" aria-label="{{ $product->name }}">
            @foreach(array_slice($decodedImages, 0, 5) as $index => $image)
                <img src="{{ $image }}"
                     class="product-img {{ $index !== 0 ? 'head' : '' }}"
                     alt="{{ $product->name }}"
                     width="400" height="400"
                     loading="lazy"
                     data-line-number="{{ $index }}">
            @endforeach
        </a>

        <div class="rating-card">
            <img class="rating-img" src="/icon/rating-img.svg" alt="Рейтинг" width="14" height="13">
            {{ number_format($productRating, 1) }}
        </div>
    </div>

    <div class="card-information">
        <div class="carousel-indicators">
            @foreach(array_slice($decodedImages, 0, 5) as $index => $image)
                <span class="indicator {{ $index == 0 ? 'active' : '' }}" data-index="{{ $index }}"></span>
            @endforeach
        </div>

        <a href="{{ $productUrl }}">
             <span class="product-card-name">
                {{ $product->name }}
            </span>
        </a>

        <div class="product-properties">
            <div class="product-properties-info">
                <a href="{{ $productUrl }}">
                    <div class="product-price-pair">
                        <span class="product-price{{ product_has_active_sale($product) ? ' is-sale-price' : '' }}">{{ number_format(product_current_price($product), 0, ',', ' ') }} KGS</span>
                        @if(product_has_active_sale($product))<del class="product-old-price tm-sale-old">{{ number_format($product->price, 0, ',', ' ') }} KGS</del>@endif
                    </div>
                </a>
                @if($showShops && $shopName !== '')
                    <a class="shop-name" href="{{ $shopUrl }}">{{ $shopName }}</a>
                @endif
            </div>

            <div class="basket {{ $isInCart ? 'is-in-cart active' : '' }}" data-product-id="{{ $product->id }}" role="button" tabindex="0" aria-label="{{ $isInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-pressed="{{ $isInCart ? 'true' : 'false' }}">
                <img class="basket-img" src="{{ $isInCart ? '/icon/basket-product-btn-active.svg' : '/icon/basket-product-btn-inactive.svg' }}" alt="{{ $isInCart ? 'В корзине' : 'В корзину' }}" width="24" height="24">
            </div>
        </div>
    </div>
</div>

<!-- Мобильная карточка -->
<div class="product-card-mob">
    <div class="image-card">
        <button class="heart-btn {{ $isFavorite ? 'active' : '' }}" type="button" aria-label="Добавить в избранное" data-product-id="{{ $product->id }}">
            <img class="heart-img" src="{{ $isFavorite ? '/icon/pressed-heart.svg' : '/icon/unpressed-heart.svg' }}" alt="Избранное" width="24" height="24">
        </button>

        <a href="{{ $productUrl }}" class="image-slider" aria-label="{{ $product->name }}">
            @foreach(array_slice($decodedImages, 0, 5) as $index => $image)
                <img src="{{ $image }}"
                     class="product-img {{ $index !== 0 ? 'head' : '' }}"
                     alt="{{ $product->name }}"
                     width="400" height="400"
                     loading="lazy"
                     data-line-number="{{ $index }}">
            @endforeach
        </a>

        <div class="rating-card">
            <img class="rating-img" src="/icon/rating-img.svg" alt="Рейтинг" width="14" height="13">
            {{ number_format($productRating, 1) }}
        </div>
    </div>

    <div class="card-information" style="display: flex; flex-direction: column; gap: 8px; padding: 8px 12px;">

        <div class="carousel-indicators">
            @foreach(array_slice($decodedImages, 0, 5) as $index => $image)
                <span class="indicator {{ $index == 0 ? 'active' : '' }}" data-index="{{ $index }}"></span>
            @endforeach
        </div>

        <!-- Название / описание -->
        <a href="{{ $productUrl }}">
             <span class="product-card-name">
                 {{ $product->name }}
            </span>
        </a>

        <!-- Цена -->
        <div class="product-price-pair">
            <span class="product-price{{ product_has_active_sale($product) ? ' is-sale-price' : '' }}">{{ number_format(product_current_price($product), 0, ',', ' ') }} KGS</span>
            @if(product_has_active_sale($product))<del class="product-old-price tm-sale-old">{{ number_format($product->price, 0, ',', ' ') }} KGS</del>@endif
        </div>

        <!-- Корзина на всю ширину -->
        <div class="basket {{ $isInCart ? 'is-in-cart active' : '' }}" data-product-id="{{ $product->id }}" role="button" tabindex="0" aria-label="{{ $isInCart ? 'Убрать из корзины' : 'Добавить в корзину' }}" aria-pressed="{{ $isInCart ? 'true' : 'false' }}" style="width: 100%; margin: 0;">
            <img class="basket-img" src="{{ $isInCart ? '/icon/basket-product-btn-active.svg' : '/icon/basket-product-btn-inactive.svg' }}" alt="{{ $isInCart ? 'В корзине' : 'В корзину' }}" width="24" height="24">
        </div>

        @if($showShops && $shopName !== '')
            <!-- Название магазина -->
            <a class="shop-name" href="{{ $shopUrl }}">{{ $shopName }}</a>
        @endif
    </div>
</div>
