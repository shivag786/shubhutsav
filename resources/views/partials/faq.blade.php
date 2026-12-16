@php($faqs = \App\Models\Faq::active()->ordered()->when($limit ?? null, fn ($q, $l) => $q->limit($l))->get())
@if ($faqs->count())
<section class="faq" id="faq">
  <div class="container faq-grid">
    <div class="faq-img reveal left img-bg"><img src="{{ img_url(setting('faq_image')) }}" alt="Frequently asked questions" loading="lazy"></div>
    <div class="reveal right">
      <span class="script">FAQ</span>
      <h2 style="font-size:clamp(1.7rem,3.6vw,2.5rem);color:var(--maroon);margin:8px 0 24px">Frequently Asked Questions</h2>
      @foreach ($faqs as $f)
        <div class="acc"><button class="acc-h">{{ $f->question }}<i class="fa-solid fa-plus"></i></button><div class="acc-b"><p>{!! nl2br(e($f->answer)) !!}</p></div></div>
      @endforeach
      @isset($more)<a href="{{ route('faq') }}" class="btn btn-maroon" style="margin-top:28px">All FAQs <i class="fa-solid fa-arrow-right"></i></a>@endisset
    </div>
  </div>
</section>
@endif
