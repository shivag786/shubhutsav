@php
  $venues = [
      'Bundelkhand Riverside',
      'Ratangarhi by Richas',
      'Orchha Resort',
      'Amar Mahal',
      'Orchha Palace',
      'Raaj Mahal Palace',
      'Raaj Villas Palace',
      'Betwa Retreat',
  ];
  $eventPhotos = range(1, 10);
@endphp
<section class="venues" id="venues">
  <div class="container">
    @include('partials.sec-head', [
        'kicker' => 'Our Venues',
        'title' => 'Wedding & Events Management',
        'text' => 'We plan, decorate and manage weddings and events at the finest hotels and palaces of Orchha.',
    ])

    <ul class="venue-list">
      @foreach ($venues as $venue)
        <li class="venue-card reveal"><i class="fa-solid fa-hotel"></i><span>{{ $venue }}</span></li>
      @endforeach
    </ul>

    <div class="gallery venue-gallery">
      @foreach ($eventPhotos as $n)
        @php($src = asset(sprintf('images/events/event-%02d.jpg', $n)))
        <div class="g-item img-bg reveal"><img src="{{ $src }}" data-full="{{ $src }}" alt="Wedding celebration managed by {{ setting('site_name', config('app.name')) }}" loading="lazy"></div>
      @endforeach
    </div>

    <div style="text-align:center;margin-top:40px" class="reveal">
      <a href="#contact" class="btn btn-gold">Book Your Venue <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>
