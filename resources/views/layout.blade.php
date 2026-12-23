<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <title>@yield('title', config('tolet.brand.name').' | '.config('tolet.brand.english_name').' — দালাল মুক্ত টু-লেট ও বাসা ভাড়া')</title>
    <meta name="description" content="@yield('meta_description', config('tolet.brand.description'))">
    <meta name="theme-color" content="#0a7a5c">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ config('tolet.brand.name') }} | {{ config('tolet.brand.english_name') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', config('tolet.brand.name').' — দালাল মুক্ত বাসা ভাড়া ও টু-লেট')">
    <meta property="og:description" content="@yield('meta_description', config('tolet.brand.description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/app.js') }}"></script>
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "WebSite",
            "name": "{{ config('tolet.brand.name') }} ({{ config('tolet.brand.english_name') }})",
            "url": "{{ url('/') }}",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "{{ url('/') }}?area={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
    </script>
    @stack('head')
</head>
<body>
<header>
    <div class="nav">
        <a class="brand" href="{{ route('home') }}">
            <span class="mark" aria-hidden="true">⌂</span>
            <span class="brand-name">টু-লেট<span class="accent">খুঁজি</span><small>ToletKhuji · দালাল মুক্ত টু-লেট</small></span>
        </a>
        <nav class="desktop-nav" aria-label="প্রধান নেভিগেশন">
            <a class="navlink {{ request()->routeIs('home', 'listings.show') ? 'active' : '' }}" href="{{ route('home') }}">বাসা খুঁজুন</a>
            <a class="navlink {{ request()->routeIs('wanted.*') ? 'active' : '' }}" href="{{ route('wanted.index') }}">বাসা চাই</a>
            @auth
                <a class="navlink {{ request()->routeIs('visits.*') ? 'active' : '' }}" href="{{ route('visits.index') }}">ভিজিট</a>
                <a class="navlink {{ request()->routeIs('saved') ? 'active' : '' }}" href="{{ route('saved') }}">পছন্দ</a>
                <a class="navlink {{ request()->routeIs('mine') ? 'active' : '' }}" href="{{ route('mine') }}">আমার বিজ্ঞাপন</a>
            @endauth
        </nav>
        <div class="nav-actions">
            @auth
                @if(auth()->user()->isAdmin())
                    <a class="quiet small" href="{{ route('admin.index') }}">অ্যাডমিন</a>
                @endif
                <form method="post" action="{{ route('logout') }}">@csrf<button class="quiet small">লগআউট</button></form>
            @else
                <a class="quiet small" href="{{ route('login') }}">লগইন</a>
            @endauth
            <a class="primary header-cta" href="{{ route('listings.create') }}">＋ <span class="cta-full">ফ্রি বিজ্ঞাপন দিন</span><span class="cta-short">বিজ্ঞাপন</span></a>
        </div>
    </div>
</header>

@if(session('ok') || $errors->any())
    <div class="wrap">
        @if(session('ok'))
            <div class="alert" role="status">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
            <div class="alert error" role="alert">
                <b>অনুগ্রহ করে নিচের তথ্যগুলো যাচাই করুন:</b>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif

<main>@yield('body')</main>

<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <b>টু-লেট<span class="accent">খুঁজি</span></b>
            <p>বাংলাদেশের ৬৪ জেলায় দালাল মুক্ত ও যাচাইকৃত বাসা ভাড়ার নির্ভরযোগ্য ঠিকানা।</p>
        </div>
        <div class="footer-links">
            <a href="{{ route('home') }}">বাসা খুঁজুন</a>
            <a href="{{ route('wanted.index') }}">বাসা চাই বোর্ড</a>
            <a href="{{ route('listings.create') }}">বিজ্ঞাপন দিন</a>
            <a href="{{ route('admin.login') }}">অ্যাডমিন লগইন</a>
        </div>
        <div class="footer-note">
            <span>নিরাপত্তা: বাসা সরাসরি দেখে ও মালিকের পরিচয় যাচাই করে লেনদেন করুন।</span>
            <small>© {{ date('Y') }} ToletKhuji (টু-লেট খুঁজি) · toletkhuji.com</small>
        </div>
    </div>
</footer>

<nav class="mobile-bottom-nav" aria-label="মোবাইল নেভিগেশন">
    <a class="{{ request()->routeIs('home', 'listings.show') ? 'active' : '' }}" href="{{ route('home') }}">
        <span class="mb-ico" aria-hidden="true">⌂</span>
        <span>খুঁজুন</span>
    </a>
    <a class="{{ request()->routeIs('wanted.*') ? 'active' : '' }}" href="{{ route('wanted.index') }}">
        <span class="mb-ico" aria-hidden="true">⌕</span>
        <span>বাসা চাই</span>
    </a>
    <a class="mb-post" href="{{ route('listings.create') }}">
        <span class="mb-ico" aria-hidden="true">＋</span>
        <span>পোস্ট</span>
    </a>
    @auth
        <a class="{{ request()->routeIs('visits.*') ? 'active' : '' }}" href="{{ route('visits.index') }}">
            <span class="mb-ico" aria-hidden="true">📅</span>
            <span>ভিজিট</span>
        </a>
        <a class="{{ request()->routeIs('mine', 'saved') ? 'active' : '' }}" href="{{ route('mine') }}">
            <span class="mb-ico" aria-hidden="true">☰</span>
            <span>আমার</span>
        </a>
    @else
        <a class="{{ request()->routeIs('saved') ? 'active' : '' }}" href="{{ route('login') }}">
            <span class="mb-ico" aria-hidden="true">♡</span>
            <span>পছন্দ</span>
        </a>
        <a class="{{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
            <span class="mb-ico" aria-hidden="true">●</span>
            <span>লগইন</span>
        </a>
    @endauth
</nav>
</body>
</html>
