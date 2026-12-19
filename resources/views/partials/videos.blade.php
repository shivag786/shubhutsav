@php($videos = ($videos ?? collect())->filter(fn ($v) => $v->youtube_id))
@if ($videos->isNotEmpty())
<section class="videos" id="videos">
  <div class="container">
    @include('partials.sec-head', [
        'kicker' => setting('videos_kicker', 'Watch Our Celebrations'),
        'title' => setting('videos_title', 'Wedding & Event Films'),
        'text' => setting('videos_text', 'Relive the colours, rituals and joy of the weddings and events we have planned — straight from our YouTube channel.'),
    ])
    <div class="video-grid">
      @foreach ($videos as $video)
        <div class="video-card reveal">
          <button type="button" class="video-frame" data-embed="{{ $video->embed_url }}&autoplay=1" aria-label="Play video">
            <img src="{{ $video->thumbnail }}" alt="Wedding & event video" loading="lazy">
            <span class="video-play"><i class="fa-solid fa-play"></i></span>
          </button>
        </div>
      @endforeach
    </div>
    @if (setting('youtube'))
      <div style="text-align:center;margin-top:40px" class="reveal">
        <a href="{{ setting('youtube') }}" target="_blank" rel="noopener" class="btn btn-gold"><i class="fa-brands fa-youtube"></i> Visit Our YouTube Channel</a>
      </div>
    @endif
  </div>
</section>
@endif
