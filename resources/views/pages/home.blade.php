@extends('layouts.app')

@section('content')
<section class="hero" id="home">
  @foreach ($sliders as $s)
    <div @class(['slide', 'active' => $loop->first])><img src="{{ img_url($s->image, 1920) }}" alt="{{ $s->title }}"></div>
  @endforeach
  <div id="petals"></div>
  <div class="container hero-content">
    <div class="script reveal">{{ setting('hero_kicker', 'Shubh Vivah • Shubh Aarambh') }}</div>
    @php($words = lines(setting('hero_typed_words')))
    <h1 class="reveal">{{ setting('hero_title', 'We Craft') }}<br><span class="typed" id="typed" data-words='@json($words)'>{{ $words[0] ?? '' }}</span></h1>
    <p class="reveal">{{ setting('hero_text') }}</p>
    <div class="hero-btns reveal">
      <a href="#contact" class="btn btn-gold"><i class="fa-regular fa-calendar-check"></i> Plan My Event</a>
      <a href="{{ wa_link('Hi, I want to plan a wedding/event') }}" target="_blank" class="btn btn-outline"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
    </div>
    <div class="hero-badges reveal">
      @foreach (\App\Models\Block::of('badge') as $b)<div><i class="{{ $b->icon }}"></i>{{ $b->title }}</div>@endforeach
    </div>
  </div>
  <div class="slide-dots" id="dots"></div>
  <div class="scroll-down">SCROLL</div>
</section>

@include('partials.stats')
@include('partials.about')
@include('partials.heritage')
@include('partials.venues')
@include('partials.services-grid', ['more' => true])
@include('partials.rituals')
@include('partials.why')
@include('partials.destinations-grid', ['more' => true])
@include('partials.packages', ['contactOnPage' => true])
@include('partials.process')
@include('partials.gallery', ['more' => true])
@include('partials.videos')
@include('partials.cta')
@include('partials.testimonials')
@include('partials.faq', ['limit' => 5, 'more' => true])
@include('partials.contact', ['source' => 'Home page'])
@endsection
