@extends('layouts.app')
@section('title', 'Wedding Packages & Pricing')
@section('meta_description', setting('packages_note'))

@section('content')
@include('partials.page-hero', ['title' => 'Packages & Pricing', 'kicker' => 'Plans for Every Budget', 'subtitle' => 'Transparent packages designed for intimate functions, grand weddings and royal destination celebrations.', 'image' => img_url(setting('packages_hero_image'), 1920)])
@include('partials.packages', ['contactOnPage' => true])
@include('partials.process')
@include('partials.faq', ['limit' => 5, 'more' => true])
@include('partials.contact', ['source' => 'Packages page'])
@endsection
