@php($testimonials = \App\Models\Testimonial::active()->ordered()->get())
@if ($testimonials->count())
<section id="testimonials" @isset($white) style="background:#fff" @endisset>
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Kind Words', 'title' => 'What Our Couples Say'])
    <div class="testi-wrap reveal">
      <div class="testi-track" id="testiTrack">
        @foreach ($testimonials as $t)
          <div class="testi"><div class="q">“</div><p>{{ $t->message }}</p><div class="who">
            @if ($t->photo)<img src="{{ $t->photo_url }}" alt="{{ $t->name }}" class="av" style="object-fit:cover">@else<div class="av">{{ $t->initials }}</div>@endif
            <div><b>{{ $t->name }}</b><small>{{ $t->event }}</small><div class="stars">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div></div></div></div>
        @endforeach
      </div>
      <div class="testi-nav"><button id="tPrev" aria-label="Previous"><i class="fa-solid fa-arrow-left"></i></button><button id="tNext" aria-label="Next"><i class="fa-solid fa-arrow-right"></i></button></div>
    </div>
  </div>
</section>
@endif
