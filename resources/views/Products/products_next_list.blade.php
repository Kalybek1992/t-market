<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
    @foreach($products as $product)
        <div class="col">
            <a href="/product/productOrderPage?product_id={{$product->id}}" class="text-decoration-none" target="_blank">
                <div class="card h-100 product-card shadow-sm">
                    <!-- Изображения товара (все картинки) -->
                    <div class="image-carousel-container">
                        @foreach(json_decode($product->image_urls) as $index => $image)
                            <img src="{{ $image }}" class="card-img-top product-image rounded carousel-image"
                                 alt="{{ $product->name }}"
                                 data-line-number="{{$index}}">
                        @endforeach
                        <div class="carousel-indicators">
                            @foreach(json_decode($product->image_urls) as $index => $image)
                                <span class="indicator" data-index="{{$index}}"></span>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-body bg-light">
                        <!-- Название товара -->
                        <h5 class="card-title text-dark fw-bold">{{ $product->name }}</h5>
                        <!-- Рейтинг товара -->
                        <div class="rating text-warning">
                            @php
                                $stars = [
                                    1.0 => '⭐☆☆☆☆',
                                    2.0 => '⭐⭐☆☆☆',
                                    3.0 => '⭐⭐⭐☆☆',
                                    4.0 => '⭐⭐⭐⭐☆',
                                    5.0 => '⭐⭐⭐⭐⭐'
                                    ][round($product->rating)]; // Инициализируем пустой массив звезд
                            @endphp
                            {{$stars}}
                        </div>
                        <!-- Описание товара -->
                        <p class="card-text text-muted" style="font-size: 0.9rem;">
                            {{ \Illuminate\Support\Str::limit($product->description, 50) }}
                        </p>
                    </div>
                    <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                        <!-- Цена и количество -->
                        <span class="price text-secondary fw-bold">{{ number_format($product->price, 0, ',', ' ') }} сом</span>
                        @if($product->quantity != -1)
                            <span class="quantity text-secondary">{{ $product->quantity }} кол.</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>
    @endforeach
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
    </div>
</div>




