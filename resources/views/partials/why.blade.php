@php($features = \App\Models\Block::of('feature'))
@if ($features->count())
<section id="why">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Why Choose Us', 'title' => 'The '.setting('site_name', 'Surendra Events').' Promise'])
    <div class="why-grid">
      @foreach ($features as $f)
        <div class="why reveal"><i class="{{ $f->icon }}"></i><h4>{{ $f->title }}</h4><p>{{ $f->description }}</p></div>
      @endforeach
    </div>
  </div>
</section>
@endif
