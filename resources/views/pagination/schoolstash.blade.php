@if ($paginator->hasPages())
    <nav class="pagination__nav" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pagination__btn pagination__btn--disabled">&lsaquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination__btn">&lsaquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination__btn pagination__btn--disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination__btn pagination__btn--active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pagination__btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination__btn">&rsaquo;</a>
        @else
            <span class="pagination__btn pagination__btn--disabled">&rsaquo;</span>
        @endif
    </nav>
@endif
