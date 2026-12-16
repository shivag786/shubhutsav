@extends('admin.layouts.app')
@section('title', 'My Account')

@section('content')
<div class="phead">
  <div>
    <div class="crumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a> / My Account</div>
    <h2>My Account</h2>
    <p>Update your name, login email and password.</p>
  </div>
</div>

<form method="POST" action="{{ route('admin.profile.update') }}" class="card" style="max-width:760px">
  @csrf @method('PUT')
  <div class="card-h"><h3><i class="fa-solid fa-user-shield"></i> Profile & Security</h3></div>
  <div class="card-b form-grid">
    <div class="f c6"><label>Name</label><input class="inp" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="f c6"><label>Email</label><input class="inp" type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="f"><hr style="border:0;border-top:1px dashed var(--line);margin:6px 0"><span class="help">Leave the password fields empty to keep your current password.</span></div>
    <div class="f c4"><label>Current Password</label><input class="inp" type="password" name="current_password" autocomplete="current-password">@error('current_password')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="f c4"><label>New Password</label><input class="inp" type="password" name="password" autocomplete="new-password">@error('password')<span class="err">{{ $message }}</span>@enderror</div>
    <div class="f c4"><label>Confirm New Password</label><input class="inp" type="password" name="password_confirmation" autocomplete="new-password"></div>
  </div>
  <div class="form-foot"><span></span><button class="btn btn-p"><i class="fa-solid fa-check"></i> Save Changes</button></div>
</form>
@endsection
