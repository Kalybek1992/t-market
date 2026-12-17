@php
    $gridProducts = is_iterable($products ?? null) ? $products : [];
    $gridOffset = (int) ($offset ?? 0);
    $inlineBannerPool = config('inline_banners', []);
    if (!is_array($inlineBannerPool)) {
        $inlineBannerPool = [];
    }
    $inlineBannerCount = count($inlineBannerPool);
@endphp

@foreach($gridProducts as $gridIndex => $product)
    @php
        $globalIndex = $gridOffset + (int) $gridIndex;
    @endphp

    @if($inlineBannerCount > 0 && $globalIndex > 0 && ($globalIndex % 4) === 3)
        @php
            $bannerOrdinal = intdiv($globalIndex - 3, 4);
            $banner = $inlineBannerPool[$bannerOrdinal % $inlineBannerCount];
            $bannerSpan = (int) ($banner['span'] ?? (($bannerOrdinal % 2 === 0) ? 3 : 2));
        @endphp
        @include('Banners.inline_banner', [
            'banner' => $banner,
            'span' => $bannerSpan,
            'ordinal' => $bannerOrdinal,
        ])
    @endif

    @include('Products._card', ['product' => $product])
@endforeach
