@if ($paginator->hasPages())
<nav class="pager">
  @if ($paginator->onFirstPage())<span class="off"><i class="fa-solid fa-chevron-left"></i></span>@else<a href="{{ $paginator->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>@endif
  @foreach ($elements as $element)
    @if (is_string($element))<span class="off">{{ $element }}</span>@endif
    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())<span class="on">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
      @endforeach
    @endif
  @endforeach
  @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>@else<span class="off"><i class="fa-solid fa-chevron-right"></i></span>@endif
</nav>
@endif
