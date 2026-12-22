@extends('main')

@section('title', 'Каталог товаров — T-MARKET Кыргызстан')
@section('meta_description', 'Каталог T-MARKET: электроника, одежда, обувь, товары для дома, красоты, детей и авто. Доставка по всем регионам Кыргызстана, оплата после обработки заказа.')
@section('canonical', url('/catalog'))

@section('content')
    <div class="container py-4 page-shell">
        @include('Partials.breadcrumbs', ['items' => [['name' => 'Каталог']]])

        <div class="page-hero mb-4">
            <div>
                <h1 class="page-title">Каталог товаров</h1>
                <p class="page-subtitle">Более 100 товаров для дома, электроники, одежды и детей. Доставка по всем областям, оплата после обработки заказа.</p>
            </div>
            <a href="#popular-products" class="btn btn-brand-outline d-none d-lg-inline-flex">
                <i class="bi bi-grid"></i> Популярные товары
            </a>
        </div>

        <div class="catalog-categories-grid mb-5">
            @foreach($categories as $category)
                <div class="catalog-category-box">
                    <div class="catalog-category-head">
                        <a class="catalog-category-card" href="{{ url($category['url'] ?? '/catalog') }}">
                            <img src="/icon/catalog/{{ $category['svg'] ?? '' }}" alt="{{ $category['name'] }}" width="24" height="24" loading="lazy">
                            <span>{{ $category['name'] }}</span>
                        </a>
                        @if(!empty($category['subcategories']))
                            <button type="button"
                                    class="catalog-category-toggle"
                                    aria-expanded="false"
                                    aria-haspopup="true"
                                    aria-controls="catalog-submenu-{{ $loop->index }}"
                                    aria-label="Показать подкатегории {{ $category['name'] }}">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        @endif
                    </div>
                    @if(!empty($category['subcategories']))
                        <div class="catalog-subcategory-links" id="catalog-submenu-{{ $loop->index }}" hidden>
                            <a class="catalog-subcategory-all" href="{{ url($category['url'] ?? '/catalog') }}">Все товары раздела</a>
                            @foreach($category['subcategories'] as $subcategory)
                                <a href="{{ url($subcategory['url'] ?? '#') }}">{{ $subcategory['name'] }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const boxes = Array.from(document.querySelectorAll('.catalog-category-box'));

                function closeBox(box) {
                    if (!box) return;
                    box.classList.remove('open');
                    const button = box.querySelector('.catalog-category-toggle');
                    const submenu = box.querySelector('.catalog-subcategory-links');
                    if (button) button.setAttribute('aria-expanded', 'false');
                    if (submenu) submenu.hidden = true;
                }

                function closeAll(except) {
                    boxes.forEach(box => {
                        if (box !== except) closeBox(box);
                    });
                }

                boxes.forEach(box => {
                    const button = box.querySelector('.catalog-category-toggle');
                    const submenu = box.querySelector('.catalog-subcategory-links');
                    if (!button || !submenu) return;

                    button.addEventListener('click', function (event) {
                        event.stopPropagation();
                        const willOpen = !box.classList.contains('open');
                        closeAll(box);
                        if (willOpen) {
                            box.classList.add('open');
                            button.setAttribute('aria-expanded', 'true');
                            submenu.hidden = false;
                            const firstLink = submenu.querySelector('a');
                            if (firstLink) firstLink.focus({ preventScroll: true });
                        } else {
                            closeBox(box);
                        }
                    });
                });

                document.addEventListener('click', function (event) {
                    if (event.target.closest('.catalog-category-box')) return;
                    closeAll(null);
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key !== 'Escape') return;
                    const openBox = boxes.find(box => box.classList.contains('open'));
                    if (!openBox) return;
                    closeBox(openBox);
                    openBox.querySelector('.catalog-category-toggle')?.focus();
                });
            });
        </script>

        <div id="popular-products">
            @if($products)
                @include('Products.products', ['products' => $products, 'productsTitle' => 'Популярные товары'])
                <div class="catalog-load-more-wrap" data-catalog-index-more-wrap @if(empty($hasMore)) hidden @endif>
                    <button type="button" class="catalog-load-more-btn" data-catalog-index-more>
                        <span class="catalog-load-more-spinner" aria-hidden="true"></span>
                        <span data-catalog-index-more-label>Показать ещё</span>
                    </button>
                </div>
            @else
                <div class="empty-state text-center mx-auto" style="max-width: 560px;">
                    <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                    <h2 class="h4 fw-bold mb-2">Товаров пока нет</h2>
                    <p class="text-muted mb-4">Каталог скоро пополнится новыми товарами. Загляните позже или выберите другую категорию.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.tmInitProductGridPager === 'function') {
                window.tmInitProductGridPager({
                    endpoint: '/products/scrollCatalogIndex',
                    wrapSelector: '[data-catalog-index-more-wrap]',
                    buttonSelector: '[data-catalog-index-more]',
                    labelSelector: '[data-catalog-index-more-label]'
                });
            }
        });
    </script>
@endsection
