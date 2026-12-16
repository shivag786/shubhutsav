<section id="gallery">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Our Portfolio', 'title' => "Moments We've Created"])
    <div class="filters reveal">
      <button class="active" data-f="all">All</button>
      @foreach ($galleryCategories as $c)<button data-f="{{ $c->slug }}">{{ $c->name }}</button>@endforeach
    </div>
    <div class="gallery" id="gallery-grid">
      @foreach ($galleryItems as $g)
        <div class="g-item img-bg" data-c="{{ $g->category?->slug }}"><img src="{{ img_url($g->image, 600) }}" data-full="{{ img_url($g->image, 1600) }}" alt="{{ $g->title }}" loading="lazy"></div>
      @endforeach
    </div>
    @isset($more)
      <div style="text-align:center;margin-top:40px" class="reveal"><a href="{{ route('gallery') }}" class="btn btn-maroon">View Full Gallery <i class="fa-solid fa-images"></i></a></div>
    @endisset
  </div>
</section>
<div class="lightbox" id="lightbox">
  <button class="lb-btn lb-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
  <button class="lb-btn lb-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
  <img src="" alt="">
  <button class="lb-btn lb-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
</div>
