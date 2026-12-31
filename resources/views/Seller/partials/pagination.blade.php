@if($paginator && $paginator->hasPages())
    <nav class="tm-seller-pagination" aria-label="{{ $label ?? 'Страницы списка' }}">
        <span>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} из {{ $paginator->total() }}</span>
        <div>
            @if(!$paginator->onFirstPage())
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Предыдущая страница">
                    @include('Partials.icon', ['name' => 'chevron-left', 'size' => 17])
                </a>
            @endif
            <span>Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Следующая страница">
                    @include('Partials.icon', ['name' => 'chevron-right', 'size' => 17])
                </a>
            @endif
        </div>
    </nav>
@endif
