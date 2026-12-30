<div class="row row-cols-1 row-cols-md-2">
    @foreach($products as $product)
        <div class="col mb-5">
            <div class="card custom-rounded product-card shadow-lg p-3 bg-light border-0 rounded-6 position-relative">
                <!-- Кнопка удаления в верхнем правом углу -->
                <button id="delete_product_basket"
                        class="btn btn-outline-danger remove-item px-2 py-1 position-absolute top-0 end-0 m-2"
                        data-id="{{ $product->id }}">
                    <i class="bi bi-trash"></i>
                    <div style="font-size: 10px;">Удалить</div>
                </button>

                <div class="d-flex gap-3 align-items-start">
                    <!-- Изображение товара -->
                    <img src="{{ json_decode($product->image_urls)[0] }}"
                         class="rounded-3 static-product-img"
                         style="object-fit: cover; width: 100px; height: 100px;"
                         alt="{{ $product->name }}"
                         data-bs-toggle="modal" data-bs-target="#modal-{{$product->id}}">

                    <!-- Описание товара -->
                    <div class="flex-grow-1">
                        <a href="{{ product_path($product) }}"
                           style="text-decoration: none;">
                            <h5 class="fw-bold text-dark mb-1">{{ $product->name }}</h5>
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
                            <p class="text-muted small">
                                {{ product_description($product) }}
                            </p>
                        </a>

                        @include('Products.product_attributes')
                        <div id="price">
                            <span class="price text-dark fw-bold"
                                  id="price-{{$product->id}}"
                                  data-prise="{{ product_current_price($product) }}"
                                  data-prise-sum="{{ number_format(product_current_price($product) * $product->quantity, 0, ',', ' ') }}">
                                {{ number_format(product_current_price($product) * $product->quantity, 0, ',', ' ') }} сом
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">

                            <div class="quantity-control d-flex align-items-center">
                                <button class="btn btn-outline-secondary"
                                        data-id-quantity="{{ $product->id }}"
                                        onclick="decreaseQuantity(this)">
                                    −
                                </button>
                                <input type="text" id="{{$product->id}}" value="{{$product->quantity}}"
                                       class="form-control text-center mx-2 border-0"
                                       style="width: 50px; font-weight: bold;" readonly>
                                <button class="btn btn-outline-secondary"
                                        data-id-quantity="{{ $product->id }}"
                                        onclick="increaseQuantity(this)">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Модальное окно -->
        <div class="modal fade custom-modal" id="modal-{{$product->id}}" tabindex="-1"
             aria-labelledby="modalLabel-{{$product->id}}" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel-{{$product->id}}">{{ $product->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Карусель -->
                        <div id="modal-carousel-{{$product->id}}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach(json_decode($product->image_urls) as $index => $image_url)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ $image_url }}" class="d-block w-100 rounded-3"
                                             alt="{{ $product->name }}">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#modal-carousel-{{$product->id}}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#modal-carousel-{{$product->id}}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
