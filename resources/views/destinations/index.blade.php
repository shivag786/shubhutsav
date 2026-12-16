@extends('layouts.app')
@section('title', 'Destination Weddings')
@section('meta_description', 'Plan your destination wedding in Udaipur, Jaipur, Goa, Kerala, Rishikesh and more with '.setting('site_name').'.')

@section('content')
@include('partials.page-hero', ['title' => 'Destination Weddings', 'kicker' => 'Wed in Paradise', 'subtitle' => setting('destinations_text'), 'image' => img_url(setting('destinations_hero_image'), 1920)])

<section>
  <div class="container">
    <div class="card-grid">
      @foreach ($destinations as $d)
        <a href="{{ route('destinations.show', $d) }}" class="card reveal">
          <div class="card-img img-bg"><img src="{{ img_url($d->image, 700) }}" alt="{{ $d->name }}" loading="lazy"><div class="tag-line">{{ strtoupper($d->tagline) }}</div></div>
          <div class="card-body"><h3><i class="fa-solid fa-location-dot" style="color:var(--gold);font-size:1rem;margin-right:6px"></i>{{ $d->name }}</h3><p>{{ $d->short_description }}</p><span class="card-link">Explore Destination <i class="fa-solid fa-arrow-right"></i></span></div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@include('partials.why')
@include('partials.cta')
@endsection
