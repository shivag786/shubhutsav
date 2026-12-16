@extends('layouts.app')
@section('title', 'Our Services')
@section('meta_description', 'Wedding planning, destination weddings, décor, Haldi, Mehndi, Sangeet, catering, corporate events and more.')

@section('content')
@include('partials.page-hero', ['title' => 'Our Services', 'kicker' => 'What We Do', 'subtitle' => setting('services_text'), 'image' => img_url(setting('services_hero_image'), 1920)])

<section>
  <div class="container">
    <div class="card-grid">
      @foreach ($services as $s)
        <a href="{{ route('services.show', $s) }}" class="card reveal">
          <div class="card-img img-bg" style="overflow:visible"><div style="position:absolute;inset:0;overflow:hidden"><img src="{{ img_url($s->image, 700) }}" alt="{{ $s->title }}" loading="lazy"></div><div class="c-ic"><i class="{{ $s->icon }}"></i></div></div>
          <div class="card-body" style="padding-top:40px"><h3>{{ $s->title }}</h3><p>{{ $s->short_description }}</p><span class="card-link">Learn More <i class="fa-solid fa-arrow-right"></i></span></div>
        </a>
      @endforeach
    </div>
  </div>
</section>
@include('partials.rituals')
@include('partials.packages', ['white' => true])
@include('partials.cta')
@endsection
