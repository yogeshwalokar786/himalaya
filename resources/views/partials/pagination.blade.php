@if ($paginator->hasPages())
  <nav class="himalaya-pagination" role="navigation" aria-label="Pagination Navigation">
    <div class="himalaya-pagination-info">
      Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong> results
    </div>

    <ul class="himalaya-pagination-list">
      {{-- Previous Page Link --}}
      @if ($paginator->onFirstPage())
        <li class="disabled" aria-disabled="true"><span>&larr; Prev</span></li>
      @else
        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Prev</a></li>
      @endif

      {{-- Pagination Elements --}}
      @foreach ($elements as $element)
        @if (is_string($element))
          <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li class="active" aria-current="page"><span>{{ $page }}</span></li>
            @else
              <li><a href="{{ $url }}">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Next Page Link --}}
      @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rarr;</a></li>
      @else
        <li class="disabled" aria-disabled="true"><span>Next &rarr;</span></li>
      @endif
    </ul>
  </nav>
@endif
