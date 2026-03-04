@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display: flex; justify-content: center; margin-top: 1rem;">
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            @if ($paginator->onFirstPage())
                <span class="btn btn-secondary" style="opacity: 0.5; pointer-events: none;">
                    <i class="fas fa-angle-right"></i>
                    <span style="margin-inline-start: 6px;">السابق</span>
                </span>
            @else
                <a class="btn btn-secondary" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <i class="fas fa-angle-right"></i>
                    <span style="margin-inline-start: 6px;">السابق</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="btn btn-secondary" style="opacity: 0.7; cursor: default;">…</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn-primary" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="btn btn-secondary" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="btn btn-secondary" href="{{ $paginator->nextPageUrl() }}" rel="next">
                    <span style="margin-inline-end: 6px;">التالي</span>
                    <i class="fas fa-angle-left"></i>
                </a>
            @else
                <span class="btn btn-secondary" style="opacity: 0.5; pointer-events: none;">
                    <span style="margin-inline-end: 6px;">التالي</span>
                    <i class="fas fa-angle-left"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
