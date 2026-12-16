<section class="dest" id="destinations">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Destination Weddings', 'title' => setting('destinations_title', 'Say "I Do" at India\'s Dreamiest Venues')])
    <div class="dest-grid">
      @foreach ($destinations as $d)
        <a href="{{ route('destinations.show', $d) }}" class="d-card {{ $d->layout !== 'normal' ? $d->layout : '' }} reveal zoom img-bg"><img src="{{ img_url($d->image, $d->layout === 'normal' ? 700 : 1000) }}" alt="{{ $d->name }}" loading="lazy"><span><b>{{ $d->name }}</b><small>{{ strtoupper($d->tagline) }}</small></span></a>
      @endforeach
    </div>
    @isset($more)
      <div style="text-align:center;margin-top:46px" class="reveal"><a href="{{ route('destinations.index') }}" class="btn btn-maroon">Explore All Destinations <i class="fa-solid fa-arrow-right"></i></a></div>
    @endisset
  </div>
</section>
