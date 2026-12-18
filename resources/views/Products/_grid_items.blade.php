@php
    $gridProducts = is_iterable($products ?? null) ? $products : [];
    $gridOffset = (int) ($offset ?? 0);
    $inlineBannerPool = config('inline_banners', []);
    if (!is_array($inlineBannerPool)) {
        $inlineBannerPool = [];
    }
    $inlineBannerCount = count($inlineBannerPool);
    $chunkBannersCount = isset($bannersCount) && $bannersCount !== null ? max(0, (int) $bannersCount) : null;
    $chunkBannerOffset = max(0, (int) ($bannerOffset ?? 0));
@endphp

@if($chunkBannersCount !== null && $inlineBannerCount > 0)
    @php
        $chunkBannersAvailable = min($chunkBannersCount, max(0, $inlineBannerCount - $chunkBannerOffset));
    @endphp
    @for($chunkBannerIndex = 0; $chunkBannerIndex < $chunkBannersAvailable; $chunkBannerIndex++)
        @php
            $bannerOrdinal = $chunkBannerOffset + $chunkBannerIndex;
            $banner = $inlineBannerPool[$bannerOrdinal];
            $bannerSpan = (int) ($banner['span'] ?? (($bannerOrdinal % 2 === 0) ? 3 : 2));
        @endphp
        @include('Banners.inline_banner', [
            'banner' => $banner,
            'span' => $bannerSpan,
            'ordinal' => $bannerOrdinal,
        ])
    @endfor

    @foreach($gridProducts as $product)
        @include('Products._card', ['product' => $product])
    @endforeach
@else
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
@endif
