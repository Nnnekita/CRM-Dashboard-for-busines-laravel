@if ($paginator->hasPages())
    <nav class="sw-pagination" role="navigation">
        <div class="sw-pagination-info">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} из {{ $paginator->total() }}
        </div>
        <div class="sw-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="sw-page sw-disabled">←</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="sw-page" rel="prev">←</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="sw-page sw-disabled">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="sw-page sw-active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="sw-page">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="sw-page" rel="next">→</a>
            @else
                <span class="sw-page sw-disabled">→</span>
            @endif
        </div>
    </nav>
@endif
