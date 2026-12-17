<div class="products-row">
    @foreach($products as $product)
        @include('Products._card', ['product' => $product])
    @endforeach
</div>
