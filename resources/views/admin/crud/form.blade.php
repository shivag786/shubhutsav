@extends('admin.layouts.app')
@php($r = $meta['route'])
@php($editing = $item->exists)
@section('title', ($editing ? 'Edit ' : 'Add ').$meta['singular'])

@section('content')
<div class="phead">
  <div>
    <div class="crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> / <a href="{{ route("admin.$r.index") }}">{{ $meta['title'] }}</a> / {{ $editing ? 'Edit' : 'Add' }}</div>
    <h2>{{ $editing ? 'Edit '.$meta['singular'] : 'Add New '.$meta['singular'] }}</h2>
  </div>
  <a href="{{ route("admin.$r.index") }}" class="btn btn-o"><i class="fa-solid fa-arrow-left"></i> Back to list</a>
</div>

<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route("admin.$r.update", $item->id) : route("admin.$r.store") }}" class="card" id="crudForm">
  @csrf
  @if ($editing) @method('PUT') @endif
  <div class="card-b">
    <div class="form-grid">
      @foreach ($fields as $f)
        @include('admin.partials.field', ['f' => $f, 'value' => old($f['name'], $item->{$f['name']} instanceof \Carbon\CarbonInterface ? $item->{$f['name']}->format('Y-m-d') : $item->{$f['name']})])
      @endforeach
    </div>
  </div>
  <div class="form-foot">
    <a href="{{ route("admin.$r.index") }}" class="btn btn-o">Cancel</a>
    <div class="r">
      <button class="btn btn-o" name="_after" value="stay"><i class="fa-solid fa-floppy-disk"></i> Save & Continue Editing</button>
      @unless ($editing)<button class="btn btn-o" name="_after" value="new"><i class="fa-solid fa-plus"></i> Save & Add Another</button>@endunless
      <button class="btn btn-p" name="_after" value="list"><i class="fa-solid fa-check"></i> Save</button>
    </div>
  </div>
</form>
@endsection

@include('admin.partials.form-scripts')
