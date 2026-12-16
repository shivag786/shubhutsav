@extends('layouts.app')
@section('title', 'Contact Us')
@section('meta_description', 'Book a free consultation with '.setting('site_name').'. Call '.setting('phone_display').' or send an enquiry.')

@section('content')
@include('partials.page-hero', ['title' => 'Contact Us', 'kicker' => "Let's Celebrate Together", 'subtitle' => 'Share your dates and dreams – we will get back with ideas and a custom quote within 24 hours.', 'image' => img_url(setting('contact_hero_image'), 1920)])
@include('partials.contact', ['source' => 'Contact page'])
@if (setting('map_embed'))
<section style="padding-top:0">
  <div class="container"><div style="border-radius:24px;overflow:hidden;box-shadow:var(--shadow);height:400px" class="reveal"><iframe src="{{ setting('map_embed') }}" width="100%" height="100%" style="border:0" loading="lazy" allowfullscreen></iframe></div></div>
</section>
@endif
@endsection
