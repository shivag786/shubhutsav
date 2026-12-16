{{-- @include('partials.page-hero', ['title' => ..., 'subtitle' => ..., 'image' => ..., 'crumbs' => ['Label' => url|null]]) --}}
<section class="page-hero">
  <div class="ph-bg" style="background-image:url('{{ $image ?? img_url(setting('page_hero_image')) }}')"></div>
  <div class="container">
    @isset($kicker)<span class="script">{{ $kicker }}</span>@endisset
    <h1>{{ $title }}</h1>
    @if (!empty($subtitle))<p>{{ $subtitle }}</p>@endif
    <div class="crumbs">
      <a href="{{ route('home') }}"><i class="fa-solid fa-house" style="font-size:.75rem;color:inherit"></i> Home</a>
      @foreach (($crumbs ?? [$title => null]) as $label => $link)
        <i class="fa-solid fa-chevron-right"></i>
        @if ($link)<a href="{{ $link }}">{{ $label }}</a>@else<span>{{ $label }}</span>@endif
      @endforeach
    </div>
  </div>
  <div class="ornament"></div>
</section>
