<section id="about">
  <div class="container about-grid">
    <div class="about-imgs reveal left">
      <div class="a1 img-bg"><img src="{{ img_url(setting('about_image_1')) }}" alt="{{ setting('about_title') }}" loading="lazy"></div>
      <div class="a2 img-bg"><img src="{{ img_url(setting('about_image_2')) }}" alt="Celebration detail" loading="lazy"></div>
      <div class="exp-badge"><b>{{ setting('experience_years', '10+') }}</b>Years of<br>Celebrations</div>
    </div>
    <div class="about-text reveal right">
      <span class="script">{{ setting('about_kicker', 'About Us') }}</span>
      <h2>{{ setting('about_title') }}</h2>
      @foreach (lines(setting('about_text')) as $para)<p>{{ $para }}</p>@endforeach
      @php($checks = \App\Models\Block::of('check'))
      @if ($checks->count())
        <div class="checks">@foreach ($checks as $c)<div><i class="fa-solid fa-check"></i>{{ $c->title }}</div>@endforeach</div>
      @endif
      @if ($showButton ?? true)
        <a href="{{ route('about') }}" class="btn btn-maroon">Know More About Us <i class="fa-solid fa-arrow-right"></i></a>
      @else
        <a href="{{ route('services.index') }}" class="btn btn-maroon">Explore Services <i class="fa-solid fa-arrow-right"></i></a>
      @endif
    </div>
  </div>
</section>
