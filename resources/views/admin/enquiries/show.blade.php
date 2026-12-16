@extends('admin.layouts.app')
@section('title', 'Enquiry #'.$e->id)

@section('content')
@php($digits = preg_replace('/\D/', '', $e->phone))
@php($wa = strlen($digits) === 10 ? '91'.$digits : $digits)
<div class="phead">
  <div>
    <div class="crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route('admin.enquiries.index') }}">Enquiries</a> / #{{ $e->id }}</div>
    <h2>{{ $e->name }} <span class="badge b-{{ $e->status }}" style="vertical-align:middle">{{ ucfirst($e->status) }}</span></h2>
    <p>Received {{ $e->created_at->format('d M Y, h:i A') }} ({{ $e->created_at->diffForHumans() }}) @if($e->source)· via {{ $e->source }}@endif</p>
  </div>
  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="tel:+{{ $wa }}" class="btn btn-o"><i class="fa-solid fa-phone"></i> Call</a>
    <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Namaste '.$e->name.'! Thank you for contacting '.setting('site_name').'. ') }}" target="_blank" class="btn btn-wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
    @if ($e->email)<a href="mailto:{{ $e->email }}" class="btn btn-o"><i class="fa-solid fa-envelope"></i> Email</a>@endif
  </div>
</div>

<div class="grid-2">
  <div class="card">
    <div class="card-h"><h3><i class="fa-solid fa-id-card"></i> Enquiry Details</h3></div>
    <div class="card-b">
      <div class="kv">
        <div><small>Phone</small><b>{{ $e->phone }}</b></div>
        <div><small>Email</small><b>{{ $e->email ?: '—' }}</b></div>
        <div><small>Event Type</small><b>{{ $e->event_type ?: '—' }}</b></div>
        <div><small>Event Date</small><b>{{ $e->event_date?->format('d M Y') ?? 'Not decided' }}</b></div>
        <div><small>City / Venue</small><b>{{ $e->city ?: '—' }}</b></div>
        <div><small>Budget</small><b>{{ $e->budget ?: '—' }}</b></div>
      </div>
      <h4 style="margin:24px 0 10px;color:var(--maroon-d)">Message</h4>
      <div class="msg">{{ $e->message ?: 'No message provided.' }}</div>
    </div>
  </div>
  <div>
    <form method="POST" action="{{ route('admin.enquiries.update', $e) }}" class="card">
      @csrf @method('PUT')
      <div class="card-h"><h3><i class="fa-solid fa-list-check"></i> Follow-up</h3></div>
      <div class="card-b form-grid">
        <div class="f"><label>Status</label>
          <select name="status" class="inp">@foreach (\App\Models\Enquiry::STATUSES as $k => $l)<option value="{{ $k }}" @selected($e->status === $k)>{{ $l }}</option>@endforeach</select>
        </div>
        <div class="f"><label>Internal Notes</label><textarea name="notes" class="inp" rows="6" placeholder="Call notes, quoted price, next steps...">{{ old('notes', $e->notes) }}</textarea></div>
      </div>
      <div class="form-foot"><span></span><button class="btn btn-p"><i class="fa-solid fa-check"></i> Update</button></div>
    </form>
    <form method="POST" action="{{ route('admin.enquiries.destroy', $e) }}" data-confirm="Delete this enquiry permanently?" style="margin-top:16px">
      @csrf @method('DELETE')
      <button class="btn btn-d" style="width:100%"><i class="fa-solid fa-trash"></i> Delete Enquiry</button>
    </form>
  </div>
</div>
@endsection
