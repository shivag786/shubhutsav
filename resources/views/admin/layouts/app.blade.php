<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'Dashboard') · {{ setting('site_name', 'Surendra Events') }} Admin</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
@stack('head')
</head>
<body>
@php
  $menu = [
    'Overview' => [
      ['admin.dashboard', 'Dashboard', 'fa-solid fa-gauge-high'],
      ['admin.enquiries.index', 'Enquiries', 'fa-solid fa-inbox', $newEnquiries],
    ],
    'Home & Sections' => [
      ['admin.sliders.index', 'Hero Slides', 'fa-solid fa-panorama'],
      ['admin.blocks.index', 'Content Blocks', 'fa-solid fa-cubes'],
      ['admin.testimonials.index', 'Testimonials', 'fa-solid fa-quote-left'],
      ['admin.faqs.index', 'FAQs', 'fa-solid fa-circle-question'],
      ['admin.videos.index', 'YouTube Videos', 'fa-brands fa-youtube'],
    ],
    'Offerings' => [
      ['admin.services.index', 'Services', 'fa-solid fa-ring'],
      ['admin.destinations.index', 'Destinations', 'fa-solid fa-map-location-dot'],
      ['admin.packages.index', 'Packages', 'fa-solid fa-gift'],
    ],
    'Media & Content' => [
      ['admin.gallery.index', 'Gallery', 'fa-solid fa-images'],
      ['admin.gallery-categories.index', 'Gallery Categories', 'fa-solid fa-tags'],
      ['admin.posts.index', 'Blog Posts', 'fa-solid fa-newspaper'],
      ['admin.pages.index', 'Custom Pages', 'fa-solid fa-file-lines'],
    ],
    'Configuration' => [
      ['admin.settings.edit', 'Site Settings', 'fa-solid fa-gear'],
      ['admin.profile', 'My Account', 'fa-solid fa-user-shield'],
    ],
  ];
  $user = auth()->user();
@endphp
<div class="adm">
  <aside class="side" id="side">
    <a href="{{ route('admin.dashboard') }}" class="side-brand"><div class="mk" style="padding:0;overflow:hidden"><img src="{{ asset('images/logo-mark.png') }}" alt="" style="width:100%;height:100%;object-fit:cover"></div><div><b>{{ setting('site_name', 'Surendra Events') }}</b><small>Admin Panel</small></div></a>
    <nav class="side-nav">
      @foreach ($menu as $group => $items)
        <div class="lbl">{{ $group }}</div>
        @foreach ($items as $m)
          @php $base = \Illuminate\Support\Str::beforeLast($m[0], '.'); @endphp
          <a href="{{ route($m[0]) }}" @class(['on' => request()->routeIs($m[0]) || ($base !== 'admin' && request()->routeIs($base.'.*'))])>
            <i class="{{ $m[2] }}"></i>{{ $m[1] }}
            @if (!empty($m[3]))<span class="cnt">{{ $m[3] }}</span>@endif
          </a>
        @endforeach
      @endforeach
    </nav>
    <div class="side-foot">© {{ date('Y') }} {{ setting('site_name', 'Surendra Events') }}</div>
  </aside>
  <div class="overlay" id="overlay"></div>

  <div class="main">
    <header class="top">
      <button class="menu-btn" id="menuBtn" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
      <h1>@yield('title', 'Dashboard')</h1>
      <div class="sp"></div>
      <a href="{{ route('home') }}" target="_blank" class="btn btn-o btn-sm"><i class="fa-solid fa-arrow-up-right-from-square"></i> <span>View Site</span></a>
      <div class="user" id="userMenu">
        <div class="av">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
        <div><b>{{ $user->name }}</b><small>Administrator</small></div>
        <i class="fa-solid fa-chevron-down" style="font-size:.7rem;color:var(--muted)"></i>
        <div class="user-dd">
          <a href="{{ route('admin.profile') }}"><i class="fa-solid fa-user-gear"></i> My Account</a>
          <a href="{{ route('admin.settings.edit') }}"><i class="fa-solid fa-gear"></i> Settings</a>
          <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
        </div>
      </div>
    </header>

    <main class="content">
      @yield('content')
    </main>
  </div>
</div>

@if (session('success'))
  <div class="toast" id="toast"><i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span><button onclick="this.parentElement.remove()">&times;</button></div>
@elseif ($errors->any())
  <div class="toast err" id="toast"><i class="fa-solid fa-circle-exclamation"></i><span>Please fix the highlighted errors.</span><button onclick="this.parentElement.remove()">&times;</button></div>
@endif

<script>
(() => {
  const side = document.getElementById('side'), ov = document.getElementById('overlay');
  document.getElementById('menuBtn').onclick = () => { side.classList.add('open'); ov.classList.add('open'); };
  ov.onclick = () => { side.classList.remove('open'); ov.classList.remove('open'); };
  const um = document.getElementById('userMenu');
  um.addEventListener('click', e => { if (!e.target.closest('.user-dd')) um.classList.toggle('open'); });
  document.addEventListener('click', e => { if (!um.contains(e.target)) um.classList.remove('open'); });
  const t = document.getElementById('toast'); if (t) setTimeout(() => t.remove(), 4500);

  // Confirm deletes
  document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));

  // AJAX toggles
  const token = document.querySelector('meta[name=csrf-token]').content;
  document.querySelectorAll('[data-toggle-url]').forEach(cb => cb.addEventListener('change', async () => {
    try {
      const r = await fetch(cb.dataset.toggleUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify({ field: cb.dataset.field }) });
      if (!r.ok) throw 0;
      cb.checked = (await r.json()).value;
    } catch (e) { cb.checked = !cb.checked; alert('Could not update. Please refresh and try again.'); }
  }));
})();
</script>
@stack('scripts')
</body>
</html>
