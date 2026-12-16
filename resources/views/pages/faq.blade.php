@extends('layouts.app')
@section('title', 'FAQ')
@section('meta_description', 'Answers to common questions about wedding & event planning with '.setting('site_name').'.')

@section('content')
@include('partials.page-hero', ['title' => 'Frequently Asked Questions', 'kicker' => 'Need Answers?', 'subtitle' => 'Everything you need to know before planning your celebration with us.', 'image' => img_url(setting('faq_image'), 1920), 'crumbs' => ['FAQ' => null]])
@include('partials.faq')
@include('partials.contact', ['source' => 'FAQ page'])
@endsection
