@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mp-pagination">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="mp-page-btn is-disabled" aria-disabled="true">‹ Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="mp-page-btn">‹ Prev</a>
        @endif

        {{-- Page numbers --}}
        <div class="mp-page-numbers">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="mp-page-dots">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="mp-page-num is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="mp-page-num">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="mp-page-btn">Next ›</a>
        @else
            <span class="mp-page-btn is-disabled" aria-disabled="true">Next ›</span>
        @endif
    </nav>
@endif