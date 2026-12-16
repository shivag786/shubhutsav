@extends('admin.layouts.app')
@section('title', 'Site Settings')

@section('content')
<div class="phead">
  <div>
    <div class="crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> / Settings</div>
    <h2>Site Settings</h2>
    <p>Contact details, homepage text, images and SEO – changes appear on the website instantly.</p>
  </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div class="set-wrap">
    <div class="card set-tabs" id="setTabs">
      @foreach ($groups as $g => [$icon, $fields])
        <button type="button" data-tab="{{ \Illuminate\Support\Str::slug($g) }}" @class(['on' => $loop->first])><i class="{{ $icon }}"></i>{{ $g }}</button>
      @endforeach
    </div>
    <div class="card">
      @foreach ($groups as $g => [$icon, $fields])
        <div class="set-pane @if($loop->first) on @endif" id="tab-{{ \Illuminate\Support\Str::slug($g) }}">
          <div class="card-h"><h3><i class="{{ $icon }}"></i> {{ $g }}</h3></div>
          <div class="card-b form-grid">
            @foreach ($fields as $key => $def)
              @php([$label, $type] = $def)
              @php($val = old($key, $values[$key] ?? ''))
              @if ($type === 'image')
                @include('admin.partials.field', ['f' => ['name' => $key, 'label' => $label, 'type' => 'image', 'help' => $def[2] ?? null], 'value' => $val])
              @else
                <div class="f {{ $type === 'text' && count($fields) > 4 ? 'c6' : '' }}">
                  <label for="s_{{ $key }}">{{ $label }}</label>
                  @if ($type === 'text')
                    <input type="text" class="inp" id="s_{{ $key }}" name="{{ $key }}" value="{{ $val }}">
                  @else
                    <textarea class="inp" id="s_{{ $key }}" name="{{ $key }}" rows="{{ $type === 'lines' ? 6 : 3 }}">{{ $val }}</textarea>
                  @endif
                  @if (!empty($def[2]))<span class="help">{{ $def[2] }}</span>@endif
                </div>
              @endif
            @endforeach
          </div>
        </div>
      @endforeach
      <div class="form-foot"><span class="help" style="color:var(--muted);font-size:.82rem"><i class="fa-solid fa-circle-info"></i> All tabs are saved together.</span><button class="btn btn-p"><i class="fa-solid fa-floppy-disk"></i> Save Settings</button></div>
    </div>
  </div>
</form>
@endsection

@include('admin.partials.form-scripts')

@push('scripts')
<script>
(() => {
  const btns = document.querySelectorAll('#setTabs button');
  const open = id => {
    btns.forEach(b => b.classList.toggle('on', b.dataset.tab === id));
    document.querySelectorAll('.set-pane').forEach(p => p.classList.toggle('on', p.id === 'tab-' + id));
    localStorage.setItem('su_set_tab', id);
  };
  btns.forEach(b => b.onclick = () => open(b.dataset.tab));
  const saved = localStorage.getItem('su_set_tab');
  if (saved && document.getElementById('tab-' + saved)) open(saved);
})();
</script>
@endpush
