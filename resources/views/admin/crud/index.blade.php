@extends('admin.layouts.app')
@section('title', $meta['title'])

@section('content')
@php($r = $meta['route'])
<div class="phead">
  <div>
    <div class="crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> / {{ $meta['title'] }}</div>
    <h2>{{ $meta['title'] }}</h2>
    @if ($meta['description'])<p>{{ $meta['description'] }}</p>@endif
  </div>
  <a href="{{ route("admin.$r.create", request()->only(array_keys($meta['filters']))) }}" class="btn btn-p"><i class="fa-solid fa-plus"></i> Add {{ $meta['singular'] }}</a>
</div>

<div class="card">
  <div class="toolbar">
    @foreach ($meta['filters'] as $col => $opts)
      <div class="tabs">
        <a href="{{ route("admin.$r.index", request()->except([$col, 'page'])) }}" @class(['on' => !request()->filled($col)])>All</a>
        @foreach ($opts as $val => $label)
          <a href="{{ route("admin.$r.index", array_merge(request()->except('page'), [$col => $val])) }}" @class(['on' => (string) request($col) === (string) $val])>{{ $label }}</a>
        @endforeach
      </div>
    @endforeach
    @if ($meta['searchable'])
      <form class="search" method="GET">
        @foreach (request()->except(['q', 'page']) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
        <i class="fa-solid fa-magnifying-glass"></i><input type="search" name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($meta['title']) }}...">
      </form>
    @endif
  </div>

  @if ($items->count())
    <div class="tbl-wrap">
      <table>
        <thead><tr>
          @foreach ($columns as $c)<th>{{ $c[1] }}</th>@endforeach
          <th style="text-align:right">Actions</th>
        </tr></thead>
        <tbody>
          @foreach ($items as $item)
            <tr>
              @foreach ($columns as $c)
                @php($v = data_get($item, $c[0]))
                @php($type = $c[2] ?? 'text')
                <td>
                  @switch($type)
                    @case('image')
                      @if ($v)<img src="{{ img_url($v, 200) }}" class="thumb" alt="">@else<div class="thumb" style="display:grid;place-items:center;color:#fff"><i class="fa-regular fa-image"></i></div>@endif
                      @break
                    @case('icon')
                      <div class="ico"><i class="{{ $v }}"></i></div>
                      @break
                    @case('toggle')
                      <label class="sw"><input type="checkbox" @checked($v) data-toggle-url="{{ route('admin.toggle', [$r, $item->id]) }}" data-field="{{ $c[0] }}"><span></span></label>
                      @break
                    @case('badge')
                      @if ($v !== null && $v !== '')<span class="badge">{{ \App\Models\Block::TYPES[$v] ?? ucfirst($v) }}</span>@else<span class="t-sub">—</span>@endif
                      @break
                    @case('date')
                      <span class="t-sub">{{ $v?->format('d M Y') ?? '—' }}</span>
                      @break
                    @case('stars')
                      <span class="stars">{{ str_repeat('★', (int) $v) }}</span>
                      @break
                    @case('slug')
                      <a href="{{ url($v) }}" target="_blank" class="t-sub">/{{ $v }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:.7rem"></i></a>
                      @break
                    @default
                      @if ($loop->first || in_array($c[0], ['title', 'name', 'question']))
                        <a href="{{ route("admin.$r.edit", $item->id) }}" class="t-main">{{ \Illuminate\Support\Str::limit($v, 70) }}</a>
                      @else
                        <span class="t-sub">{{ \Illuminate\Support\Str::limit($v, 50) ?: '—' }}</span>
                      @endif
                  @endswitch
                </td>
              @endforeach
              <td>
                <div class="acts-cell">
                  <a href="{{ route("admin.$r.edit", $item->id) }}" class="btn btn-o btn-ic" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="{{ route("admin.$r.destroy", $item->id) }}" data-confirm="Delete this {{ strtolower($meta['singular']) }}? This cannot be undone.">
                    @csrf @method('DELETE')
                    <button class="btn btn-d btn-ic" title="Delete"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $items->links('admin.partials.pagination') }}
  @else
    <div class="empty">
      <i class="{{ $meta['icon'] }}"></i>
      <p>{{ request('q') ? 'No results for "'.request('q').'".' : 'Nothing here yet.' }}</p>
      <a href="{{ route("admin.$r.create") }}" class="btn btn-p"><i class="fa-solid fa-plus"></i> Add {{ $meta['singular'] }}</a>
    </div>
  @endif
</div>
@endsection
