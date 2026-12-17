@include('Partials.breadcrumbs', [
    'items' => $categories_breadcrumbs ?? [],
    'showProductMeta' => true,
    'product' => $product ?? null,
])
