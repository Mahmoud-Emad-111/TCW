@if ($paginator->hasPages())
    <nav class="dm-page ">
        <ul class="dm-pagination d-flex">
            <li class="dm-pagination__item">
                @if ($paginator->onFirstPage())
                    <a href="#" class="disabled dm-pagination__link pagination-control"><span
                            class="la la-angle-left"></span></a>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="dm-pagination__link pagination-control"><span
                            class="la la-angle-left"></span></a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <a href="#" class="disabled dm-pagination__link"><span
                                class="page-number">{{ $element }}</span></a>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <a href="#" class="dm-pagination__link active"><span
                                        class="page-number">{{ $page }}</span></a>
                            @else
                                <a href="{{ $url }}" class="dm-pagination__link"><span
                                        class="page-number">{{ $page }}</span></a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="dm-pagination__link pagination-control"><span
                            class="la la-angle-right"></span></a>
                @else
                    <a href="#" class="dm-pagination__link pagination-control"><span
                            class="la la-angle-right"></span></a>
                @endif
            </li>
            <li class="dm-pagination__item">
                <div class="paging-option">
                    <select name="page-number" class="page-selection">
                        <option value="20">20/page</option>
                        <option value="40">40/page</option>
                        <option value="60">60/page</option>
                    </select>
                </div>
            </li>
        </ul>
    </nav>
@endif
