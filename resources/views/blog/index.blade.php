@extends('layouts.app')
@section('title', 'Wedding Blog & Ideas')
@section('meta_description', 'Wedding planning tips, décor ideas, destination guides and inspiration.')

@section('content')
@include('partials.page-hero', ['title' => 'Blog & Inspiration', 'kicker' => 'Ideas • Tips • Trends', 'subtitle' => 'Planning guides, décor trends and real wedding stories from our team.', 'image' => img_url(setting('blog_hero_image'), 1920), 'crumbs' => ['Blog' => null]])
<section>
  <div class="container">
    @if ($posts->count())
      <div class="card-grid">
        @foreach ($posts as $p)
          <a href="{{ route('blog.show', $p) }}" class="card reveal">
            <div class="card-img img-bg"><img src="{{ img_url($p->image, 700) }}" alt="{{ $p->title }}" loading="lazy">
              @if ($p->category)<span class="chip">{{ $p->category }}</span>@endif
              @if ($p->published_at)<span class="date"><b>{{ $p->published_at->format('d') }}</b>{{ strtoupper($p->published_at->format('M Y')) }}</span>@endif
            </div>
            <div class="card-body">
              <div class="meta"><span><i class="fa-regular fa-user"></i>{{ $p->author ?: 'Team' }}</span><span><i class="fa-regular fa-clock"></i>{{ $p->reading_time }} min read</span></div>
              <h3>{{ $p->title }}</h3><p>{{ $p->excerpt }}</p><span class="card-link">Read Article <i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </a>
        @endforeach
      </div>
      {{ $posts->links('vendor.pagination.su') }}
    @else
      <div class="empty"><i class="fa-regular fa-newspaper"></i><p>New articles coming soon.</p></div>
    @endif
  </div>
</section>
@endsection
