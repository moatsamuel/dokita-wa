@if ($paginator->hasPages())
  <nav class="mt-4 flex flex-wrap items-center justify-between gap-3" aria-label="Doctor directory pages">
    @if ($paginator->count())
      <p class="small muted">
        Showing {{ $paginator->firstItem() }}@if ($paginator->count() > 1)–{{ $paginator->lastItem() }}@endif of {{ $paginator->total() }} doctors
      </p>
    @endif

    <div class="flex flex-wrap items-center gap-3">
      @if ($paginator->previousPageUrl())
        <a class="nav-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <span aria-hidden="true">{{ $element }}</span>
        @else
          @foreach ($element as $page => $url)
            @if ($page === $paginator->currentPage())
              <span class="nav-link" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
            @else
              <a class="nav-link" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a class="nav-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
      @endif
    </div>
  </nav>
@endif
