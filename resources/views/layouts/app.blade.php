<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php $siteName = setting('site_name', 'Surendra Events'); @endphp
<title>@hasSection('title')@yield('title') | {{ $siteName }}@else{{ setting('meta_title', $siteName.' | Wedding & Event Planners in India') }}@endif</title>
<meta name="description" content="@yield('meta_description', setting('meta_description'))">
<meta property="og:title" content="@yield('title', $siteName)">
<meta property="og:description" content="@yield('meta_description', setting('meta_description'))">
<meta property="og:type" content="website">
@hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@endif
<meta name="theme-color" content="#0b0a08">
<link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/logo-mark.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Great+Vibes&family=Jost:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@stack('head')
</head>
<body>

<div id="preloader"><div class="loader-ring"></div><img class="loader-logo" src="{{ asset('images/logo-mark.png') }}" alt=""></div>

@php
  $nav = [
    ['home', 'Home'], ['about', 'About'], ['services.index', 'Services'], ['destinations.index', 'Destinations'],
    ['packages', 'Packages'], ['gallery', 'Gallery'], ['blog.index', 'Blog'], ['contact', 'Contact'],
  ];
  $isActive = fn ($r) => request()->routeIs($r) || request()->routeIs(str_replace('.index', '.*', $r));
@endphp

<header id="header">
  <div class="topbar">
    <div class="container">
      <div class="tb-left"><i class="fa-solid fa-location-dot"></i>{{ setting('topbar_text', 'Orchha, Jhansi • Weddings & Events Across India') }}</div>
      <div><a href="{{ tel_link() }}"><i class="fa-solid fa-phone"></i>{{ setting('phone_display', '+91 63937 37192') }}</a><a href="mailto:{{ setting('email') }}"><i class="fa-solid fa-envelope"></i>{{ setting('email') }}</a></div>
    </div>
  </div>
  <div class="container">
    <nav>
      <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }}" class="logo-img"></a>
      <ul class="nav-links">
        @foreach ($nav as [$r, $label])
          @if ($r === 'services.index' && $navServices->count())
            <li class="has-dd"><a href="{{ route($r) }}" @class(['active' => $isActive($r)])>{{ $label }}<i class="fa-solid fa-chevron-down"></i></a>
              <ul class="dd">
                @foreach ($navServices as $s)
                  <li><a href="{{ route('services.show', $s) }}"><i class="{{ $s->icon }}"></i>{{ $s->title }}</a></li>
                @endforeach
              </ul>
            </li>
          @elseif ($r !== 'contact')
            <li><a href="{{ route($r) }}" @class(['active' => $isActive($r)])>{{ $label }}</a></li>
          @endif
        @endforeach
        <li><a href="{{ route('contact') }}" class="nav-cta">Book Consultation</a></li>
      </ul>
      <button class="hamburger" id="hamburger" aria-label="Menu"><span></span><span></span><span></span></button>
    </nav>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu">
  <button class="mm-close" id="mmClose" aria-label="Close menu">&#10005;</button>
  @foreach ($nav as [$r, $label])<a href="{{ route($r) }}">{{ $label }}</a>@endforeach
  <a href="{{ route('faq') }}">FAQ</a>
  <div class="mm-contact">
    <a href="{{ tel_link() }}" aria-label="Call"><i class="fa-solid fa-phone"></i></a>
    <a href="{{ wa_link() }}" target="_blank" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
    @if (setting('instagram'))<a href="{{ setting('instagram') }}" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>@endif
  </div>
</div>

@yield('content')

<footer class="has-mandir">
  <div class="container f-grid">
    <div>
      <a href="{{ route('home') }}" class="logo" style="margin-bottom:18px"><img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }}" class="logo-img logo-img-lg"></a>
      <p style="font-size:.92rem">{{ setting('footer_about') }}</p>
      <div class="socials" style="margin-top:22px">
        @foreach (['instagram' => 'fa-instagram', 'facebook' => 'fa-facebook-f', 'youtube' => 'fa-youtube', 'pinterest' => 'fa-pinterest-p'] as $k => $ic)
          @if (setting($k))<a href="{{ setting($k) }}" target="_blank" aria-label="{{ ucfirst($k) }}"><i class="fa-brands {{ $ic }}"></i></a>@endif
        @endforeach
      </div>
    </div>
    <div><h4>Quick Links</h4><ul>
      <li><a href="{{ route('about') }}">About Us</a></li>
      <li><a href="{{ route('packages') }}">Packages</a></li>
      <li><a href="{{ route('gallery') }}">Gallery</a></li>
      <li><a href="{{ route('blog.index') }}">Blog</a></li>
      <li><a href="{{ route('faq') }}">FAQ</a></li>
      @foreach ($footerPages as $p)<li><a href="{{ route('page', $p) }}">{{ $p->title }}</a></li>@endforeach
    </ul></div>
    <div><h4>Services</h4><ul>
      @foreach ($navServices->take(6) as $s)<li><a href="{{ route('services.show', $s) }}">{{ $s->title }}</a></li>@endforeach
    </ul></div>
    <div><h4>Contact</h4><ul>
      <li><i class="fa-solid fa-phone" style="color:var(--gold);margin-right:8px"></i><a href="{{ tel_link() }}">{{ setting('phone_display') }}</a></li>
      <li><i class="fa-brands fa-whatsapp" style="color:var(--gold);margin-right:8px"></i><a href="{{ wa_link() }}" target="_blank">Chat on WhatsApp</a></li>
      <li><i class="fa-solid fa-envelope" style="color:var(--gold);margin-right:8px"></i><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></li>
      <li><i class="fa-solid fa-location-dot" style="color:var(--gold);margin-right:8px"></i>{{ setting('address', 'Serving Pan India') }}</li>
      <li><i class="fa-solid fa-clock" style="color:var(--gold);margin-right:8px"></i>{{ setting('hours') }}</li>
    </ul></div>
  </div>
  <div class="f-bottom">© <span id="yr"></span> {{ setting('copyright', $siteName.', Orchha. All rights reserved.') }} | Made with <i class="fa-solid fa-heart" style="color:#e0475e"></i> in India</div>
</footer>

<div class="float-btns">
  <a href="{{ wa_link(setting('whatsapp_message', "Hello, I'm interested in your wedding & event planning services.")) }}" target="_blank" class="fb wa" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i><span class="tip">Chat on WhatsApp</span></a>
  <a href="{{ tel_link() }}" class="fb call" aria-label="Call"><i class="fa-solid fa-phone"></i><span class="tip">Call {{ setting('phone_display') }}</span></a>
</div>
<button class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}"></script>
@stack('scripts')
</body>
</html>
