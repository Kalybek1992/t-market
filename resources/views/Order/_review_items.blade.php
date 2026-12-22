@foreach($reviews as $review)
    @include('Order._review_item', [
        'review' => $review,
        'product' => $product,
        'detailImages' => $detailImages,
        'detailCommentCounts' => $detailCommentCounts,
        'detailVotes' => $detailVotes,
        'isCommentAuthorized' => $isCommentAuthorized,
        'showPhotos' => !empty($showPhotos) && $loop->first,
    ])
@endforeach
