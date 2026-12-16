@php($stats = \App\Models\Block::of('stat'))
@if ($stats->count())
<section class="stats" @isset($plain) style="margin-top:0;padding:60px 0 0" @endisset>
  <div class="container">
    <div class="stats-grid reveal" style="grid-template-columns:repeat({{ min(4, $stats->count()) }},1fr)">
      @foreach ($stats as $s)
        @php(preg_match('/^(\d+)(.*)$/', (string) $s->value, $m))
        <div class="stat"><i class="{{ $s->icon }}"></i><h3><span class="count" data-to="{{ $m[1] ?? 0 }}">0</span>{{ $m[2] ?? '' }}</h3><p>{{ $s->title }}</p></div>
      @endforeach
    </div>
  </div>
</section>
@endif
