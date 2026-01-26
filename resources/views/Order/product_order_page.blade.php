@extends('main')

@section('content')

    @include('Catalog.categories_link')

    @include('Products.product_information')
    @if($products)
        @include('Products.products_type')
    @endif
@endsection

