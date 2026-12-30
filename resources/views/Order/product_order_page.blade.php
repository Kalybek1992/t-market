@extends('main')

@php
    $productImagesForSeo = json_decode($product->image_urls ?? '[]', true);
    if (!is_array($productImagesForSeo) || count($productImagesForSeo) === 0) {
        $productImagesForSeo = ['/image/TestProductImg/product-test.png'];
    }
    $productAttributesForSeo = json_decode($product->attributes ?? '{}', true);
    if (!is_array($productAttributesForSeo)) {
        $productAttributesForSeo = [];
    }
    $seoDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', strip_tags(product_description($product))), 157);
    $productAbsoluteUrl = product_url($product);
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => $seoDescription,
        'sku' => (string) $product->id,
        'image' => array_map(static fn ($img) => str_starts_with($img, 'http') ? $img : url($img), $productImagesForSeo),
        'brand' => [
            '@type' => 'Brand',
            'name' => $productAttributesForSeo['Бренд'] ?? 'T-MARKET',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => $productAbsoluteUrl,
            'priceCurrency' => 'KGS',
            'price' => product_current_price($product),
            'availability' => ((int) ($product->quantity ?? 0) > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'T-MARKET',
            ],
        ],
    ];
    $breadcrumbsSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [],
    ];
    foreach (($categories_breadcrumbs ?? []) as $index => $crumb) {
        $breadcrumbsSchema['itemListElement'][] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $crumb['name'],
            'item' => url($crumb['url'] ?? '/catalog'),
        ];
    }
    $breadcrumbsSchema['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => count($categories_breadcrumbs ?? []) + 1,
        'name' => $product->name,
        'item' => $productAbsoluteUrl,
    ];
@endphp

@section('title', $product->name . ' — купить в Кыргызстане | T-MARKET')
@section('meta_description', $seoDescription)
@section('canonical', $productAbsoluteUrl)
@section('og_type', 'product')
@section('og_image', str_starts_with($productImagesForSeo[0], 'http') ? $productImagesForSeo[0] : url($productImagesForSeo[0]))

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/tmarket-lightbox.css') }}?v=1">
    @endpush

    @include('Catalog.categories_link')

    @include('Products.product_information')
    @include('Products.product_mobile_anchors')
    @include('Products.product_mobile_sections')
    @if($products)
        @include('Products.products_type')
    @endif

    @include('Order.reviews-and-description')
    @include('Products.product_mobile_delivery')
    @include('Products.product_mobile_styles')
    @include('Products.product_mobile_scripts')

    <script src="{{ asset('js/tmarket-lightbox.js') }}?v=1" defer></script>

@endsection
