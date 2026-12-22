<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title','টু-লেট বাংলাদেশ | ToLet BD')</title><meta name="description" content="বাংলাদেশে বাসা, রুম ও অফিস ভাড়া খুঁজুন।"><link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml"><link rel="stylesheet" href="{{ asset('css/app.css') }}"><script defer src="{{ asset('js/app.js') }}"></script></head><body>
<header><div class="nav"><a class="brand" href="{{ route('home') }}"><span class="mark">⌂</span><span class="brand-name">tolet<span class="accent">বিডি</span><small>টু-লেট বাংলাদেশ</small></span></a><nav><a class="navlink {{ request()->routeIs('home','listings.show')?'active':'' }}" href="{{ route('home') }}">বাসা খুঁজুন</a><a class="navlink {{ request()->routeIs('saved')?'active':'' }}" href="{{ route('saved') }}">পছন্দের তালিকা</a><a class="navlink {{ request()->routeIs('mine')?'active':'' }}" href="{{ route('mine') }}">আমার বিজ্ঞাপন</a></nav><div class="nav-actions">
@auth
@if(auth()->user()->isAdmin())<a class="quiet" href="{{ route('admin.index') }}">অ্যাডমিন</a>@endif
<form method="post" action="{{ route('logout') }}">@csrf<button class="quiet">লগআউট</button></form>
@else <a class="quiet" href="{{ route('login') }}">লগইন</a>@endauth
<a class="primary" href="{{ route('listings.create') }}">＋ বিজ্ঞাপন দিন</a></div></div></header>
@if(session('ok') || $errors->any())<div class="wrap">
@if(session('ok'))<div class="alert" role="status">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert error" role="alert"><b>অনুগ্রহ করে তথ্য যাচাই করুন।</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
</div>@endif
<main>@yield('body')</main>
<footer><div class="footer-inner"><div><b>tolet<span class="accent">বিডি</span></b><p>সহজে খুঁজুন, নিশ্চিন্তে থাকুন।</p></div><span>বাসা দেখে ও মালিক যাচাই করে লেনদেন করুন।</span><a class="text-link" href="{{ route('admin.login') }}">অ্যাডমিন লগইন</a></div></footer>
</body></html>
