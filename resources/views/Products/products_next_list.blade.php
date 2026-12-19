<div class="products-row">
    @include('Products._grid_items', [
        'products' => $products,
        'offset' => $offset ?? 0,
        'bannersCount' => $bannersCount ?? null,
        'bannerOffset' => $bannerOffset ?? 0,
        'showInlineBanners' => $showInlineBanners ?? false,
    ])
</div>
