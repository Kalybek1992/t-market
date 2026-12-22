<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
    @foreach($products as $product)
        <div class="col">
            <a href="/product/productOrderPage?product_id={{ $product->id }}" class="text-decoration-none" target="_blank">
                <div class="card h-100 product-card shadow-sm">
                    <!-- Изображения товара -->
                    <div class="image-carousel-container">
                        @foreach(json_decode($product->image_urls) as $index => $image)
                            <img src="{{ $image }}" class="card-img-top product-image rounded carousel-image"
                                 alt="{{ $product->name }}"
                                 data-line-number="{{ $index }}">
                        @endforeach
                        <div class="carousel-indicators">
                            @foreach(json_decode($product->image_urls) as $index => $image)
                                <span class="indicator" data-index="{{ $index }}"></span>
                            @endforeach
                        </div>
                    </div>
                    <div class="card-body bg-light">
                        <h5 class="card-title text-dark fw-bold">{{ $product->name }}</h5>
                        <div class="rating text-warning">
                            @php
                                $stars = [
                                    1.0 => '⭐☆☆☆☆',
                                    2.0 => '⭐⭐☆☆☆',
                                    3.0 => '⭐⭐⭐☆☆',
                                    4.0 => '⭐⭐⭐⭐☆',
                                    5.0 => '⭐⭐⭐⭐⭐'
                                ][round($product->rating)];
                            @endphp
                            {{ $stars }}
                        </div>
                        <p class="card-text text-muted" style="font-size: 0.9rem;">
                            {{ \Illuminate\Support\Str::limit(product_description($product), 50) }}
                        </p>
                    </div>
                    <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                        <span class="price text-secondary fw-bold">{{ number_format($product->price, 0, ',', ' ') }} сом</span>
                        @if($product->quantity != -1)
                            <span class="quantity text-secondary">{{ $product->quantity }} кол.</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<button id="scrollToTop">&#8679;</button>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let scrollToTopBtn = document.getElementById("scrollToTop");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 300) {
                scrollToTopBtn.style.display = "block";
            } else {
                scrollToTopBtn.style.display = "none";
            }
        });

        scrollToTopBtn.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    });
</script>

<style>
    #scrollToTop {
        position: fixed;
        top: 50%;
        right: 20px;
        width: 50px;
        height: 50px;
        background: #212529;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        font-size: 24px;
        text-align: center;
        line-height: 50px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transform: translateY(-50%); /* Центрирование по вертикали */
        z-index: 1000; /* Устанавливает приоритет по слоям */
    }


</style>

<style>
    @php
        echo file_get_contents(config('app.css_path') . 'products.css')
    @endphp
</style>

<script>
    @php
        echo file_get_contents(config('app.js_path') . 'DynamicProductImage.js');
    @endphp
</script>
