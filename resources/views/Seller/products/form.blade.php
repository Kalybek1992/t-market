@extends('main')

@php
    $editing = is_array($product);
    $pageHeading = $editing ? 'Редактирование товара' : 'Новый товар';
@endphp

@section('title', $pageHeading . ' — панель продавца T-MARKET')
@section('meta_description', 'Создание и редактирование карточки товара магазина T-MARKET.')
@section('canonical', url('/seller/products' . ($editing ? '/' . $product['id'] . '/edit' : '/create')))
@section('robots', 'noindex, nofollow')

@section('content')
    @php $sellerFormErrors = session('errors'); @endphp
    @include('Partials.breadcrumbs', [
        'items' => [
            ['name' => 'Личный кабинет', 'url' => url('/profile')],
            ['name' => 'Панель продавца', 'url' => route('seller.products.index')],
            ['name' => $pageHeading],
        ],
    ])
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-redesign.css') }}?v=20261230banners1">
    @endpush

    <main class="tm-redesign tm-seller-page">
        <a class="tm-skip" href="#tm-seller-content">Перейти к содержимому</a>
        <div class="tm-wrap tm-seller-wrap" id="tm-seller-content">
            <header class="tm-seller-head tm-seller-head--form">
                <div class="tm-seller-head__copy">
                    <a class="tm-seller-back" href="{{ route('seller.products.index') }}">
                        @include('Partials.icon', ['name' => 'arrow-left', 'size' => 16])
                        К списку товаров
                    </a>
                    <p class="tm-seller-shop">{{ $shop->shop_name }}</p>
                    <h1 class="tm-display">{{ $pageHeading }}</h1>
                    <p class="tm-lead">Точные данные помогают покупателям быстрее выбрать товар.</p>
                </div>
            </header>

            @include('Seller.partials.nav', ['sellerNavActive' => 'products'])

            @if($sellerFormErrors && $sellerFormErrors->any())
                <div class="tm-seller-errors" role="alert">
                    <strong>Проверьте данные карточки</strong>
                    <ul>
                        @foreach($sellerFormErrors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="tm-seller-form" method="POST"
                  action="{{ $editing ? route('seller.products.update', $product['id']) : route('seller.products.store') }}"
                  enctype="multipart/form-data" data-seller-form>
                @csrf
                @if($editing)
                    @method('PUT')
                @endif
                <div class="tm-seller-form__main">
                    <section class="tm-seller-form-section">
                        <div class="tm-seller-form-section__head">
                            <span class="tm-seller-form-section__index">01</span>
                            <div>
                                <h2>Карточка товара</h2>
                                <p>Название, описание и место в каталоге</p>
                            </div>
                        </div>

                        <label class="tm-seller-field">
                            <span>Название товара <b aria-hidden="true">*</b></span>
                            <input class="tm-input" type="text" name="name" maxlength="255" required
                                   value="{{ old('name', $product['name'] ?? '') }}" placeholder="Например, настольная лампа">
                        </label>

                        <label class="tm-seller-field">
                            <span>Описание <b aria-hidden="true">*</b></span>
                            <textarea class="tm-input tm-seller-textarea" name="description" rows="6" maxlength="20000" required
                                      placeholder="Расскажите о материалах, особенностях и комплектации">{{ old('description', $product['description'] ?? '') }}</textarea>
                            <small>До 20 000 символов</small>
                        </label>

                        <div class="tm-seller-field-grid">
                            <label class="tm-seller-field">
                                <span>Категория <b aria-hidden="true">*</b></span>
                                <select class="tm-input tm-input--select tm-seller-select" name="category_id" required data-seller-category>
                                    <option value="">Выберите категорию</option>
                                    @foreach($sellerCategories as $category)
                                        <option value="{{ $category->id }}"
                                                @selected((string) old('category_id', $product['category']['id'] ?? '') === (string) $category->id)>
                                            {{ $category->name_ru ?: $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="tm-seller-field">
                                <span>Подкатегория <b aria-hidden="true">*</b></span>
                                <select class="tm-input tm-input--select tm-seller-select" name="subcategory_id" required data-seller-subcategory>
                                    <option value="">Сначала выберите категорию</option>
                                    @foreach($subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}" data-category="{{ $subcategory->category_id }}"
                                                @selected((string) old('subcategory_id', $product['subcategory']['id'] ?? '') === (string) $subcategory->id)>
                                            {{ $subcategory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                        <label class="tm-seller-field">
                            <span>Тип товара — третий уровень</span>
                            <select class="tm-input tm-input--select tm-seller-select" name="type_id" data-seller-type>
                                <option value="0" @selected((string) old('type_id', $product['type']['id'] ?? 0) === '0')>Без дополнительного типа</option>
                                @foreach($productTypes as $type)
                                    <option value="{{ $type->id }}" data-subcategory="{{ $type->subcategory_id }}"
                                            @selected((string) old('type_id', $product['type']['id'] ?? 0) === (string) $type->id)>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small>Список зависит от выбранной подкатегории. Если для неё нет третьего уровня, оставьте «Без дополнительного типа».</small>
                        </label>

                        <details class="tm-seller-optional">
                            <summary>Добавить описание на кыргызском</summary>
                            <label class="tm-seller-field">
                                <span>Описание на кыргызском</span>
                                <textarea class="tm-input tm-seller-textarea" name="description_ky" rows="4" maxlength="20000"
                                          placeholder="Товардын сүрөттөлүшү">{{ old('description_ky', $product['description_ky'] ?? '') }}</textarea>
                            </label>
                        </details>
                    </section>

                    <aside class="tm-seller-form-aside">
                        <section class="tm-seller-form-section tm-seller-form-section--aside">
                            <div class="tm-seller-form-section__head">
                                <span class="tm-seller-form-section__index">02</span>
                                <div>
                                    <h2>Цена и остаток</h2>
                                    <p>Текущие данные для каталога</p>
                                </div>
                            </div>
                            <label class="tm-seller-field">
                                <span>Цена, сом <b aria-hidden="true">*</b></span>
                                <input class="tm-input" type="number" name="price" min="0.01" max="9999999999.99" step="0.01" required
                                       value="{{ old('price', $product['price'] ?? '') }}" placeholder="0">
                            </label>
                            <label class="tm-seller-field">
                                <span>Количество на складе <b aria-hidden="true">*</b></span>
                                <input class="tm-input" type="number" name="quantity" min="0" max="1000000000" step="1" required
                                       value="{{ old('quantity', $product['quantity'] ?? 0) }}" placeholder="0">
                            </label>
                            <label class="tm-seller-field">
                                <span>Подготовка к отправке, дней</span>
                                <input class="tm-input" type="number" name="processing_days" min="1" max="30" step="1"
                                       value="{{ old('processing_days', $product['processing_days'] ?? '') }}" placeholder="По настройкам магазина">
                                <small>Срок по этому товару. Если оставить пустым, возьмём срок магазина.</small>
                            </label>
                            <div class="tm-seller-field-grid">
                                <label class="tm-seller-field">
                                    <span>Доставка от, дней <b aria-hidden="true">*</b></span>
                                    <input class="tm-input" type="number" name="delivery_min_days" min="1" max="60" step="1" required
                                           value="{{ old('delivery_min_days', $product['delivery_min_days'] ?? 2) }}">
                                </label>
                                <label class="tm-seller-field">
                                    <span>Доставка до, дней <b aria-hidden="true">*</b></span>
                                    <input class="tm-input" type="number" name="delivery_max_days" min="1" max="60" step="1" required
                                           value="{{ old('delivery_max_days', $product['delivery_max_days'] ?? 7) }}">
                                </label>
                            </div>
                            <p class="tm-seller-form-hint">Показывается покупателю на странице товара. Максимум не может быть меньше минимума.</p>
                            <p class="tm-seller-form-hint">
                                @include('Partials.icon', ['name' => 'info', 'size' => 16])
                                Нулевой остаток оставит товар в карточке, но покупатели увидят, что его нет в наличии.
                            </p>
                        </section>

                        <section class="tm-seller-form-section tm-seller-form-section--aside">
                            <div class="tm-seller-form-section__head">
                                <span class="tm-seller-form-section__index">03</span>
                                <div>
                                    <h2>Акционная цена</h2>
                                    <p>Скидка отобразится в каталоге и корзине</p>
                                </div>
                            </div>
                            <label class="tm-seller-field">
                                <span>Цена со скидкой, сом</span>
                                <input class="tm-input" type="number" name="sale_price" min="0.01" max="9999999999.99" step="0.01"
                                       value="{{ old('sale_price', $product['sale_price'] ?? '') }}" placeholder="Оставьте пустым, если акции нет">
                            </label>
                            <label class="tm-seller-field">
                                <span>Акция начинается</span>
                                <input class="tm-input" type="datetime-local" name="sale_starts_at"
                                       value="{{ old('sale_starts_at', !empty($product['sale_starts_at']) ? \Illuminate\Support\Carbon::createFromTimestamp((int) $product['sale_starts_at'], config('app.timezone'))->format('Y-m-d\\TH:i') : '') }}">
                            </label>
                            <label class="tm-seller-field">
                                <span>Акция заканчивается</span>
                                <input class="tm-input" type="datetime-local" name="sale_ends_at"
                                       value="{{ old('sale_ends_at', !empty($product['sale_ends_at']) ? \Illuminate\Support\Carbon::createFromTimestamp((int) $product['sale_ends_at'], config('app.timezone'))->format('Y-m-d\\TH:i') : '') }}">
                                <small>Без дат акция действует сразу и до ручного удаления цены.</small>
                            </label>
                        </section>

                        <section class="tm-seller-form-section tm-seller-form-section--aside">
                            <div class="tm-seller-form-section__head">
                                <span class="tm-seller-form-section__index">04</span>
                                <div>
                                    <h2>Фотографии</h2>
                                    <p>{{ $editing ? 'Добавьте фото к карточке' : 'Добавьте хотя бы одно фото' }}</p>
                                </div>
                            </div>
                            @if($editing && !empty($product['images']))
                                <div class="tm-seller-current-images" aria-label="Текущие фотографии">
                                    @foreach($product['images'] as $image)
                                        @php $imageSrc = \Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : url($image); @endphp
                                        <img src="{{ $imageSrc }}" alt="Текущее фото товара {{ $product['name'] }}" loading="lazy">
                                    @endforeach
                                </div>
                            @endif
                            <label class="tm-seller-upload">
                                <input type="file" name="images[]" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                                       multiple data-seller-files>
                                <span class="tm-seller-upload__icon">@include('Partials.icon', ['name' => 'image', 'size' => 21])</span>
                                <span class="tm-seller-upload__title" data-seller-files-label>Выбрать фотографии</span>
                                <span class="tm-seller-upload__hint">JPG, PNG, WEBP или GIF · до 5 МБ каждое</span>
                            </label>
                            <div class="tm-seller-selected-images" data-seller-preview aria-live="polite" aria-label="Выбранные фотографии"></div>
                            <label class="tm-seller-field tm-seller-url-field">
                                <span>Или ссылка на фото</span>
                                <input class="tm-input" type="url" name="image_url" maxlength="500" value="{{ old('image_url') }}" placeholder="https://…">
                            </label>
                            <small class="tm-seller-upload-limit">До 10 фотографий в карточке</small>
                        </section>
                    </aside>
                </div>

                <div class="tm-seller-form-actions">
                    <a class="tm-btn tm-btn--ghost" href="{{ route('seller.products.index') }}">Отмена</a>
                    <button class="tm-btn tm-btn--primary" type="submit">
                        @include('Partials.icon', ['name' => $editing ? 'check' : 'plus', 'size' => 17])
                        {{ $editing ? 'Сохранить изменения' : 'Добавить товар' }}
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script src="{{ asset('js/tmarket-seller.js') }}?v=20261224seller4" defer></script>
@endsection
