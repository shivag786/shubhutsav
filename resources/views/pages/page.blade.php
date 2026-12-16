@extends('layouts.app')
@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
@include('partials.page-hero', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image ? img_url($page->image, 1920) : null])
<section>
  <div class="container" style="max-width:900px">
    <div class="side-card reveal" style="padding:50px"><div class="prose">{!! $page->content !!}</div></div>
  </div>
</section>
@endsection
