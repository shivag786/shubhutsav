@extends('layouts.app')
@section('title', 'Gallery')
@section('meta_description', 'Browse our portfolio of weddings, Haldi, Mehndi, décor and parties.')

@section('content')
@include('partials.page-hero', ['title' => 'Our Gallery', 'kicker' => 'Portfolio', 'subtitle' => 'A glimpse into the celebrations we have had the honour to create.', 'image' => img_url(setting('gallery_hero_image'), 1920)])
@include('partials.gallery')
@include('partials.cta')
@endsection
