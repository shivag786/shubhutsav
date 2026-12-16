@php($steps = \App\Models\Block::of('step'))
@if ($steps->count())
<section class="process">
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'How We Work', 'title' => 'Your Journey With Us'])
    <div class="steps">
      @foreach ($steps as $s)
        <div class="step reveal"><div class="circle"><i class="{{ $s->icon }}"></i><b>{{ $loop->iteration }}</b></div><h4>{{ $s->title }}</h4><p>{{ $s->description }}</p></div>
      @endforeach
    </div>
  </div>
</section>
@endif
