<section class="services" id="services">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'What We Do', 'title' => setting('services_title', 'Our Premium Services'), 'text' => setting('services_text')])
    <div class="svc-grid">
      @foreach ($services as $s)
        <a href="{{ route('services.show', $s) }}" class="svc reveal img-bg"><img src="{{ img_url($s->image, 700) }}" alt="{{ $s->title }}" loading="lazy"><div class="svc-body"><div class="ic"><i class="{{ $s->icon }}"></i></div><h3>{{ $s->title }}</h3><p>{{ $s->short_description }}</p></div></a>
      @endforeach
    </div>
    @isset($more)
      <div style="text-align:center;margin-top:46px" class="reveal"><a href="{{ route('services.index') }}" class="btn btn-maroon">View All Services <i class="fa-solid fa-arrow-right"></i></a></div>
    @endisset
  </div>
</section>
