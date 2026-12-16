<div class="sec-head reveal">
  <span class="script">{{ $kicker }}</span>
  <h2>{{ $title }}</h2>
  @unless ($noDivider ?? false)<div class="divider"><i class="fa-solid fa-diamond"></i></div>@endunless
  @if (!empty($text))<p>{{ $text }}</p>@endif
</div>
