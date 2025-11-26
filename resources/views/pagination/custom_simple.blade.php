@if ($paginator->hasPages())
    <nav class="custom-pagination">
        {{-- Page Number Text --}}
        <span>
            {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }} pages
        </span>

        <div class="pagination-arrows">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="arrow disabled"><i data-lucide="chevron-left"></i></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="arrow" rel="prev"><i data-lucide="chevron-left"></i></a>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="arrow" rel="next"><i data-lucide="chevron-right"></i></a>
            @else
                <span class="arrow disabled"><i data-lucide="chevron-right"></i></span>
            @endif
        </div>
    </nav>
@endif