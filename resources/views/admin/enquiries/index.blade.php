@extends('admin.layouts.app')
@section('title', 'Enquiries')

@section('content')
<div class="phead">
  <div>
    <div class="crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> / Enquiries</div>
    <h2>Enquiries</h2>
    <p>Leads submitted through the website contact forms.</p>
  </div>
  <a href="{{ route('admin.enquiries.export', request()->only('status', 'q')) }}" class="btn btn-g"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
</div>

<div class="card">
  <div class="toolbar">
    <div class="tabs">
      <a href="{{ route('admin.enquiries.index', request()->only('q')) }}" @class(['on' => !request('status')])>All <span class="n">{{ $total }}</span></a>
      @foreach (\App\Models\Enquiry::STATUSES as $k => $label)
        <a href="{{ route('admin.enquiries.index', array_merge(request()->only('q'), ['status' => $k])) }}" @class(['on' => request('status') === $k])>{{ $label }} <span class="n">{{ $counts[$k] ?? 0 }}</span></a>
      @endforeach
    </div>
    <form class="search" method="GET">
      @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
      <i class="fa-solid fa-magnifying-glass"></i><input type="search" name="q" value="{{ request('q') }}" placeholder="Name, phone, email, city...">
    </form>
  </div>

  @if ($items->count())
    <div class="tbl-wrap">
      <table>
        <thead><tr><th>Client</th><th>Event</th><th>Event Date</th><th>Budget</th><th>Received</th><th>Status</th><th style="text-align:right">Actions</th></tr></thead>
        <tbody>
          @foreach ($items as $e)
            <tr @if($e->status === 'new') style="background:#fffaf3" @endif>
              <td><a href="{{ route('admin.enquiries.show', $e) }}" class="t-main">{{ $e->name }}</a><div class="t-sub">{{ $e->phone }}@if($e->email) · {{ $e->email }}@endif</div></td>
              <td>{{ $e->event_type ?: '—' }}<div class="t-sub">{{ $e->city }}</div></td>
              <td>{{ $e->event_date?->format('d M Y') ?? '—' }}</td>
              <td class="t-sub">{{ $e->budget ?: '—' }}</td>
              <td class="t-sub" title="{{ $e->created_at }}">{{ $e->created_at->diffForHumans() }}</td>
              <td><span class="badge b-{{ $e->status }}">{{ ucfirst($e->status) }}</span></td>
              <td>
                <div class="acts-cell">
                  <a href="https://wa.me/{{ preg_replace('/\D/', '', strlen(preg_replace('/\D/', '', $e->phone)) === 10 ? '91'.$e->phone : $e->phone) }}" target="_blank" class="btn btn-wa btn-ic" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                  <a href="{{ route('admin.enquiries.show', $e) }}" class="btn btn-o btn-ic" title="View"><i class="fa-solid fa-eye"></i></a>
                  <form method="POST" action="{{ route('admin.enquiries.destroy', $e) }}" data-confirm="Delete this enquiry?">@csrf @method('DELETE')<button class="btn btn-d btn-ic" title="Delete"><i class="fa-solid fa-trash"></i></button></form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $items->links('admin.partials.pagination') }}
  @else
    <div class="empty"><i class="fa-regular fa-envelope-open"></i><p>No enquiries found.</p></div>
  @endif
</div>
@endsection
