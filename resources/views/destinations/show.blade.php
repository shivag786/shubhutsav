@extends('layouts.app')
@section('title', $destination->name.' Destination Wedding')
@section('meta_description', $destination->short_description)
@section('og_image', img_url($destination->image, 1200))

@section('content')
@include('partials.page-hero', ['title' => $destination->name, 'kicker' => $destination->tagline, 'subtitle' => $destination->short_description, 'image' => img_url($destination->image, 1920), 'crumbs' => ['Destinations' => route('destinations.index'), $destination->name => null]])

<section>
  <div class="container detail-grid">
    <article class="reveal">
      @if ($destination->image)<div class="detail-cover img-bg"><img src="{{ img_url($destination->image, 1200) }}" alt="{{ $destination->name }}"></div>@endif
      <div class="prose">{!! $destination->description !!}</div>
      <a href="{{ route('contact', ['city' => $destination->name, 'service' => 'Destination Wedding']) }}#contact" class="btn btn-maroon" style="margin-top:20px"><i class="fa-solid fa-plane-departure"></i> Plan My {{ $destination->name }} Wedding</a>
    </article>
    <aside class="sidebar">
      <div class="side-card">
        <h4>Other Destinations</h4>
        <ul class="side-list">
          @foreach ($others as $d)
            <li><a href="{{ route('destinations.show', $d) }}" @class(['on' => $d->id === $destination->id])><i class="fa-solid fa-location-dot"></i>{{ $d->name }}</a></li>
          @endforeach
        </ul>
      </div>
      @include('partials.side-cta')
    </aside>
  </div>
</section>
@include('partials.packages', ['white' => true])
@endsection
