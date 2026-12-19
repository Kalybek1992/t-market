<div class="container py-3">
    @include('Products.products', ['products' => $products, 'productsTitle' => 'Похожие товары', 'showCatalogFiller' => true])

    <div class="catalog-load-more-wrap" data-similar-more-wrap @if(empty($hasMore)) hidden @endif>
        <button type="button" class="catalog-load-more-btn" data-similar-more>
            <span class="catalog-load-more-spinner" aria-hidden="true"></span>
            <span data-similar-more-label>Показать ещё</span>
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.tmInitProductGridPager === 'function') {
            window.tmInitProductGridPager({
                endpoint: '/products/scrollProductsType',
                wrapSelector: '[data-similar-more-wrap]',
                buttonSelector: '[data-similar-more]',
                labelSelector: '[data-similar-more-label]',
                payload: () => ({
                    product_id: {{ (int) $product_id }},
                    type_id: {{ (int) $type_id }}
                })
            });
        }
    });
</script>

<style>
    @media (max-width: 1024px) {
        .container.py-3 {
            padding-top: 0 !important;
        }

        .container.py-3 .similar-products-title {
            margin-top: 0;
        }
    }
</style>
