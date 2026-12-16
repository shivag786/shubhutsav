@php
  $name = $f['name'];
  $type = $f['type'];
  $col = $f['col'] ?? 12;
  $required = str_contains($f['rules'] ?? '', 'required');
  $err = $errors->first($name) ?: $errors->first($name.'_url') ?: $errors->first($name.'_file');
@endphp
<div class="f c{{ $col }}">
  @if ($type !== 'checkbox')
    <label for="fld_{{ $name }}">{{ $f['label'] }} @if ($required)<span style="color:var(--red)">*</span>@endif</label>
  @endif

  @switch($type)
    @case('textarea')
      <textarea class="inp @if($err) is-err @endif" id="fld_{{ $name }}" name="{{ $name }}" rows="3">{{ $value }}</textarea>
      @break

    @case('lines')
      <textarea class="inp @if($err) is-err @endif" id="fld_{{ $name }}" name="{{ $name }}" rows="6" style="font-family:Consolas,monospace;font-size:.88rem">{{ $value }}</textarea>
      @break

    @case('richtext')
      <div class="rte" data-target="fld_{{ $name }}"></div>
      <textarea id="fld_{{ $name }}" name="{{ $name }}" hidden>{{ $value }}</textarea>
      @break

    @case('number')
      <input type="number" class="inp" id="fld_{{ $name }}" name="{{ $name }}" value="{{ $value }}">
      @break

    @case('date')
      <input type="date" class="inp @if($err) is-err @endif" id="fld_{{ $name }}" name="{{ $name }}" value="{{ $value }}">
      @break

    @case('select')
      <select class="inp @if($err) is-err @endif" id="fld_{{ $name }}" name="{{ $name }}">
        @foreach ($f['options'] as $k => $label)
          <option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $label }}</option>
        @endforeach
      </select>
      @break

    @case('checkbox')
      <label style="font-weight:600;font-size:.85rem;color:#4d3b40">&nbsp;</label>
      <label class="check"><span class="sw"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)><span></span></span><b>{{ $f['label'] }}</b></label>
      @break

    @case('icon')
      <div class="icon-inp">
        <div class="pv"><i class="{{ $value }}"></i></div>
        <input type="text" class="inp icon-src @if($err) is-err @endif" id="fld_{{ $name }}" name="{{ $name }}" value="{{ $value }}" placeholder="fa-solid fa-ring">
      </div>
      <div class="icon-picks">
        @foreach (['ring','heart','spa','music','utensils','camera','plane-departure','champagne-glasses','cake-candles','briefcase','hand-sparkles','sun','fire','horse','gem','crown','star','award','gift','city','people-group','user-tie','clock','wand-magic-sparkles','shield-heart','comments','pen-ruler','handshake','map-location-dot','calendar-check'] as $ic)
          <button type="button" data-icon="fa-solid fa-{{ $ic }}" title="{{ $ic }}"><i class="fa-solid fa-{{ $ic }}"></i></button>
        @endforeach
      </div>
      @break

    @case('image')
      @php $isUrl = $value && preg_match('#^(https?:)?//#', $value); @endphp
      <div class="img-field">
        <div class="img-pv">@if ($value)<img src="{{ img_url($value, 600) }}" alt="">@endif<i class="fa-regular fa-image"></i></div>
        <div class="img-ctl">
          <label class="drop"><input type="file" name="{{ $name }}_file" accept="image/*" class="img-file"><i class="fa-solid fa-cloud-arrow-up"></i><span>Click or drop an image to upload <small>(max 5 MB)</small></span></label>
          <div class="or">— or paste image URL —</div>
          <input type="text" class="inp img-url @if($err) is-err @endif" name="{{ $name }}_url" value="{{ old($name.'_url', $value) }}" placeholder="https://...">
          @if ($value && ! $isUrl)<span class="help"><i class="fa-solid fa-circle-info"></i> Currently using an uploaded file. Clear the box to remove it.</span>@endif
        </div>
      </div>
      @break

    @default
      <input type="text" class="inp @if($err) is-err @endif" id="fld_{{ $name }}" name="{{ $name }}" value="{{ $value }}" @if($required) required @endif>
  @endswitch

  @if ($err)<span class="err">{{ $err }}</span>@endif
  @if (!empty($f['help']))<span class="help">{{ $f['help'] }}</span>@endif
</div>
