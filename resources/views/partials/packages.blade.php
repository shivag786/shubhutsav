@php($packages = \App\Models\Package::active()->ordered()->get())
@if ($packages->count())
<section id="packages" @isset($white) style="background:#fff" @endisset>
  <div class="container">
    @include('partials.sec-head', ['kicker' => 'Our Packages', 'title' => 'Plans for Every Celebration', 'text' => setting('packages_note', 'Indicative starting prices – final quote depends on guests, city & venue.')])
    <div class="pkg-grid">
      @foreach ($packages as $p)
        <div @class(['pkg reveal', 'pop' => $p->is_popular])>
          @if ($p->is_popular)<span class="tag">MOST POPULAR</span>@endif
          <h3>{{ $p->name }}</h3><p class="sub">{{ $p->subtitle }}</p>
          <div class="price">{{ $p->price }}<small>{{ $p->price_note }}</small></div><p class="sub">{{ $p->guests }}</p>
          <ul>@foreach ($p->feature_list as $f)<li><i class="fa-solid fa-check"></i>{{ $f }}</li>@endforeach</ul>
          <a href="{{ ($contactOnPage ?? false) ? '#contact' : route('contact', ['package' => $p->name]).'#contact' }}" class="btn {{ $p->is_popular ? 'btn-gold' : 'btn-maroon' }}" data-pkg="{{ $p->name }}" style="justify-content:center">Get Quote</a>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif
