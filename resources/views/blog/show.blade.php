@extends('layouts.app')
@section('title', $post->title)
@section('meta_description', $post->meta_description ?: $post->excerpt)
@section('og_image', img_url($post->image, 1200))

@section('content')
@include('partials.page-hero', ['title' => $post->title, 'kicker' => $post->category, 'image' => img_url($post->image, 1920), 'crumbs' => ['Blog' => route('blog.index'), \Illuminate\Support\Str::limit($post->title, 30) => null]])
<section>
  <div class="container detail-grid">
    <article class="reveal">
      <div class="post-meta">
        <span><i class="fa-regular fa-user"></i>{{ $post->author ?: 'Team' }}</span>
        @if ($post->published_at)<span><i class="fa-regular fa-calendar"></i>{{ $post->published_at->format('d M Y') }}</span>@endif
        <span><i class="fa-regular fa-clock"></i>{{ $post->reading_time }} min read</span>
      </div>
      @if ($post->image)<div class="detail-cover img-bg"><img src="{{ img_url($post->image, 1200) }}" alt="{{ $post->title }}"></div>@endif
      <div class="prose">{!! $post->body !!}</div>
      <div class="share"><b>Share:</b>
        <a href="https://wa.me/?text={{ urlencode($post->title.' '.url()->current()) }}" target="_blank" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="https://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}" target="_blank" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
      </div>
    </article>
    <aside class="sidebar">
      @if ($recent->count())
      <div class="side-card recent">
        <h4>Recent Articles</h4>
        @foreach ($recent as $r)
          <a href="{{ route('blog.show', $r) }}"><img src="{{ img_url($r->image, 200) }}" alt="" class="img-bg"><div><b>{{ $r->title }}</b><small>{{ $r->published_at?->format('d M Y') }}</small></div></a>
        @endforeach
      </div>
      @endif
      @include('partials.side-cta')
    </aside>
  </div>
</section>
@endsection
