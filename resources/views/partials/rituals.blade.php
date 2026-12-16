@php($rituals = \App\Models\Block::of('ritual'))
@if ($rituals->count())
<section class="rituals">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Har Rasam, Perfect', 'title' => 'Every Ritual, Beautifully Managed', 'text' => 'We plan every function of the big fat Indian wedding – swipe to explore.', 'noDivider' => true])
    <div class="ritual-track reveal">
      @foreach ($rituals as $r)
        <div class="ritual"><div class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div><i class="{{ $r->icon }}"></i><h4>{{ $r->title }}</h4><p>{{ $r->description }}</p></div>
      @endforeach
    </div>
  </div>
</section>
@endif
