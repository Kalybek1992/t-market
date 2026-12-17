<div class="products-row">
    @include('Products._grid_items', ['products' => $products, 'offset' => $offset ?? 0])
</div>
