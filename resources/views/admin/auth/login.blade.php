<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title>Admin Login · {{ setting('site_name', 'Surendra Events') }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="login">
  <div class="login-art">
    <div>
      <div class="mk" style="padding:0;overflow:hidden"><img src="{{ asset('images/logo-mark.png') }}" alt="" style="width:100%;height:100%;object-fit:cover"></div>
      <h2>Manage every celebration from one place.</h2>
      <p>Update your website content, track enquiries and keep your portfolio fresh – all from the {{ setting('site_name', 'Surendra Events') }} admin panel.</p>
    </div>
  </div>
  <div class="login-form">
    <form class="login-box" method="POST" action="{{ route('admin.login') }}">
      @csrf
      <h1>Welcome back 👋</h1>
      <p>Sign in to your admin account</p>
      @if ($errors->any())<div class="alert alert-err"><i class="fa-solid fa-circle-exclamation"></i>{{ $errors->first() }}</div>@endif
      @if (session('success'))<div class="alert alert-ok"><i class="fa-solid fa-circle-check"></i>{{ session('success') }}</div>@endif
      <div class="f"><label>Email</label><div class="inp-ic"><i class="fa-solid fa-envelope"></i><input class="inp" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@example.com"></div></div>
      <div class="f"><label>Password</label><div class="inp-ic"><i class="fa-solid fa-lock"></i><input class="inp" type="password" name="password" required placeholder="••••••••"></div></div>
      <label class="check" style="height:auto;border:0;background:none;padding:0"><span class="sw"><input type="checkbox" name="remember" value="1"><span></span></span><b>Remember me</b></label>
      <button class="btn btn-p" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Sign In</button>
      <p style="text-align:center;margin-top:24px;font-size:.85rem"><a href="{{ route('home') }}" style="color:var(--maroon)"><i class="fa-solid fa-arrow-left"></i> Back to website</a></p>
    </form>
  </div>
</div>
</body>
</html>
