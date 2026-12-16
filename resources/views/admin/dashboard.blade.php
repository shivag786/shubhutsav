@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
@php($hour = now()->hour)
<div class="welcome">
  <div style="position:relative">
    <h2>Good {{ $hour < 12 ? 'Morning' : ($hour < 17 ? 'Afternoon' : 'Evening') }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}! ✨</h2>
    <p>Here's what's happening with {{ setting('site_name') }} today – {{ now()->format('l, d F Y') }}.</p>
  </div>
  <div class="acts">
    <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="btn btn-g"><i class="fa-solid fa-bell"></i> View New Enquiries</a>
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-o"><i class="fa-solid fa-camera"></i> Add Photo</a>
  </div>
</div>

<div class="tiles">
  @foreach ($stats as [$label, $val, $icon, $link, $color])
    <a href="{{ $link }}" class="tile t-{{ $color }}"><div class="ic"><i class="{{ $icon }}"></i></div><div><b>{{ number_format($val) }}</b><small>{{ $label }}</small></div></a>
  @endforeach
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-h"><h3><i class="fa-solid fa-chart-column"></i> Enquiries – Last 14 Days</h3><span class="badge">{{ $chart->sum('count') }} total</span></div>
    <div class="card-b">
      @php($max = max(1, $chart->max('count')))
      <div class="bars">
        @foreach ($chart as $d)
          <div class="bar"><span style="height:{{ max(2, $d['count'] / $max * 100) }}%" data-v="{{ $d['count'] }} on {{ $d['label'] }}"></span><small>{{ $d['short'] }}</small></div>
        @endforeach
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-h"><h3><i class="fa-solid fa-filter"></i> Enquiry Pipeline</h3></div>
    <div class="card-b status-list">
      @php($tot = max(1, $byStatus->sum()))
      @foreach (['new' => 'var(--maroon)', 'contacted' => 'var(--blue)', 'booked' => 'var(--green)', 'closed' => '#999'] as $s => $c)
        <div class="row"><b>{{ ucfirst($s) }}</b><div class="prog"><i style="width:{{ ($byStatus[$s] ?? 0) / $tot * 100 }}%;background:{{ $c }}"></i></div><span style="min-width:28px;text-align:right;font-weight:600">{{ $byStatus[$s] ?? 0 }}</span></div>
      @endforeach
      <a href="{{ route('admin.enquiries.export') }}" class="btn btn-o btn-sm" style="margin-top:8px"><i class="fa-solid fa-file-csv"></i> Export all to CSV</a>
    </div>
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-h"><h3><i class="fa-solid fa-inbox"></i> Recent Enquiries</h3><a href="{{ route('admin.enquiries.index') }}" class="btn btn-o btn-sm">View all</a></div>
    @forelse ($recent as $e)
      <a href="{{ route('admin.enquiries.show', $e) }}" class="list-item">
        <div class="av">{{ mb_strtoupper(mb_substr($e->name, 0, 1)) }}</div>
        <div class="grow"><b>{{ $e->name }}</b><small>{{ $e->event_type ?: 'Enquiry' }} @if($e->city)· {{ $e->city }}@endif · {{ $e->created_at->diffForHumans() }}</small></div>
        <span class="badge b-{{ $e->status }}">{{ ucfirst($e->status) }}</span>
      </a>
    @empty
      <div class="empty"><i class="fa-regular fa-envelope-open"></i><p>No enquiries yet. They'll appear here when visitors submit the contact form.</p></div>
    @endforelse
  </div>
  <div class="card">
    <div class="card-h"><h3><i class="fa-solid fa-calendar-days"></i> Upcoming Events</h3></div>
    @forelse ($upcoming as $e)
      <a href="{{ route('admin.enquiries.show', $e) }}" class="list-item">
        <div class="date-box"><b>{{ $e->event_date->format('d') }}</b><small>{{ $e->event_date->format('M') }}</small></div>
        <div class="grow"><b>{{ $e->name }}</b><small>{{ $e->event_type }} @if($e->city)· {{ $e->city }}@endif</small></div>
        <span class="badge b-{{ $e->status }}">{{ ucfirst($e->status) }}</span>
      </a>
    @empty
      <div class="empty" style="padding:40px 20px"><i class="fa-regular fa-calendar"></i><p>Booked or contacted enquiries with an event date show up here.</p></div>
    @endforelse
  </div>
</div>

<div class="mini-links">
  @foreach ($content as [$label, $count, $icon, $route])
    <a href="{{ route($route) }}"><i class="{{ $icon }}"></i><b>{{ $count }}</b><small>{{ $label }}</small></a>
  @endforeach
</div>
@endsection
