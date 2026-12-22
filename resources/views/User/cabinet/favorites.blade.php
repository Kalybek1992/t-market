<div class="tm-cabinet-panel tm-page-favorites" data-cabinet-panel="favorites" @if(($activeTab ?? 'orders') !== 'favorites') hidden @endif>
    <header class="tm-page-head tm-reveal">
        <div>
            @if(($activeTab ?? 'orders') === 'favorites')
                <h1 class="tm-display">Избранное</h1>
            @else
                <h2 class="tm-display">Избранное</h2>
            @endif
            <p class="tm-lead">Товары, которые вы отметили сердечком. Можно сразу добавить их в корзину или открыть страницу товара.</p>
        </div>
        @if($favorites)
            <div class="tm-page-head__actions">
                <span class="tm-tag">{{ $favoritesCount }} {{ plural_ru($favoritesCount, 'товар', 'товара', 'товаров') }}</span>
            </div>
        @endif
    </header>

    @if($favorites)
        <div class="tm-favorites-wrap" data-page="favorites">
            @include('Products.products', [
                'products' => $favorites,
                'productsTitle' => '',
                'favoritesPage' => true,
                'showInlineBanners' => false,
                'showCatalogFiller' => false,
                'hasMore' => !empty($favoritesHasMore),
            ])
            <div class="catalog-load-more-wrap" data-favorites-more-wrap @if(empty($favoritesHasMore)) hidden @endif>
                <button type="button" class="catalog-load-more-btn" data-favorites-more>
                    <span class="catalog-load-more-spinner" aria-hidden="true"></span>
                    <span data-favorites-more-label>Показать ещё</span>
                </button>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof window.tmInitProductGridPager === 'function') {
                    window.tmInitProductGridPager({
                        endpoint: '/favorites/scroll',
                        rowSelector: '.tm-favorites-wrap .products-row',
                        wrapSelector: '[data-favorites-more-wrap]',
                        buttonSelector: '[data-favorites-more]',
                        labelSelector: '[data-favorites-more-label]'
                    });
                }
            });
        </script>
    @else
        <div class="tm-bezel tm-bezel--soft tm-reveal">
            <div class="tm-bezel__inner">
                <div class="tm-empty">
                    <span class="tm-empty__icon" aria-hidden="true">@include('Partials.icon', ['name' => 'heart', 'size' => 24])</span>
                    <h3>В избранном пока пусто</h3>
                    <p>Нажимайте на сердечко в карточке товара, чтобы сохранить его здесь и вернуться к покупке позже.</p>
                    <a href="{{ url('/catalog') }}" class="tm-btn tm-btn--primary">Перейти в каталог</a>
                </div>
            </div>
        </div>
    @endif
</div>
