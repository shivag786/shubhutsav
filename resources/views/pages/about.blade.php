@extends('layouts.app')
@section('title', 'About Us')
@section('meta_description', setting('about_meta', 'Learn about '.setting('site_name').' – our story, team and promise.'))

@section('content')
@include('partials.page-hero', ['title' => 'About Us', 'kicker' => 'Our Story', 'subtitle' => setting('about_hero_text'), 'image' => img_url(setting('about_hero_image'), 1920)])

<section style="padding-bottom:40px">
  <div class="container">
    <div class="mv-grid">
      <div class="mv reveal"><i class="fa-solid fa-bullseye"></i><h4>Our Mission</h4><p>{{ setting('mission') }}</p></div>
      <div class="mv reveal"><i class="fa-solid fa-eye"></i><h4>Our Vision</h4><p>{{ setting('vision') }}</p></div>
      <div class="mv reveal"><i class="fa-solid fa-gem"></i><h4>Our Values</h4><p>{{ setting('values') }}</p></div>
    </div>
  </div>
</section>
@include('partials.about', ['showButton' => false])
@include('partials.heritage')
@include('partials.stats', ['plain' => true])
@include('partials.why')
@include('partials.process')
@include('partials.testimonials', ['white' => true])
@include('partials.cta')
@endsection
