@extends('layouts.app')
@section('title', $service->title)
@section('meta_description', $service->meta_description ?: $service->short_description)
@section('og_image', img_url($service->image, 1200))

@section('content')
@include('partials.page-hero', ['title' => $service->title, 'kicker' => 'Our Services', 'subtitle' => $service->short_description, 'image' => img_url($service->image, 1920), 'crumbs' => ['Services' => route('services.index'), $service->title => null]])

<section>
  <div class="container detail-grid">
    <article class="reveal">
      @if ($service->image)<div class="detail-cover img-bg"><img src="{{ img_url($service->image, 1200) }}" alt="{{ $service->title }}"></div>@endif
      <div class="prose">{!! $service->description !!}</div>
      <div class="hl-grid">
        <div class="hl"><i class="fa-solid fa-user-tie"></i><b>Dedicated Manager</b><small>One point of contact</small></div>
        <div class="hl"><i class="fa-solid fa-indian-rupee-sign"></i><b>Transparent Quote</b><small>No hidden charges</small></div>
        <div class="hl"><i class="fa-solid fa-headset"></i><b>24×7 Support</b><small>On-ground team</small></div>
      </div>
      <a href="{{ route('contact', ['service' => $service->title]) }}#contact" class="btn btn-maroon"><i class="fa-regular fa-calendar-check"></i> Enquire About {{ $service->title }}</a>
    </article>
    <aside class="sidebar">
      <div class="side-card">
        <h4>All Services</h4>
        <ul class="side-list">
          @foreach ($allServices as $s)
            <li><a href="{{ route('services.show', $s) }}" @class(['on' => $s->id === $service->id])><i class="{{ $s->icon }}"></i>{{ $s->title }}</a></li>
          @endforeach
        </ul>
      </div>
      @include('partials.side-cta')
    </aside>
  </div>
</section>
@include('partials.process')
@include('partials.testimonials', ['white' => true])
@endsection
