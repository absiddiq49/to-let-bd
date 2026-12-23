@extends('layout')
@section('title', 'টু-লেট খুঁজি | ToletKhuji — বাংলাদেশের দালাল মুক্ত টু-লেট ও বাসা ভাড়া')
@section('body')
<section class="hero">
    <div class="wrap hero-inner">
        <div>
            <div class="hero-label">বাংলাদেশের ৬৪ জেলার জন্য বিশ্বস্ত টু-লেট</div>
            <h1>দালাল ছাড়াই খুঁজুন,<br><span>নিজের পছন্দের বাসা।</span></h1>
            <p>পরিবার, ব্যাচেলর (ছেলে/মেয়ে), সাবলেট কিংবা অফিস — আসল ভাড়া, সার্ভিস চার্জ ও মালিকের সরাসরি তথ্য এক জায়গায়।</p>
            <div class="trust-stats">
                <div class="trust-pill"><b>{{ $quickStats['live'] ?? $listings->total() }}</b> <span>খালি বিজ্ঞাপন</span></div>
                <div class="trust-pill"><b>{{ $quickStats['immediate'] ?? 0 }}</b> <span>এখনই খালি</span></div>
                <div class="trust-pill"><b>{{ $quickStats['direct_owner'] ?? 0 }}</b> <span>সরাসরি মালিক</span></div>
                <div class="trust-pill"><b>{{ $quickStats['verified'] ?? 0 }}</b> <span>যাচাইকৃত বাসা</span></div>
            </div>
        </div>
        <aside class="hero-card">
            <h3>কেন টু-লেট খুঁজি আলাদা?</h3>
            <ul>
                <li>সরাসরি মালিক বনাম ব্রোকার স্পষ্টভাবে চিহ্নিত</li>
                <li>ব্যাচেলর / ফ্যামিলি ফিল্টার — অযথা কল করার ঝামেলা নেই</li>
                <li>ভাড়ার সাথে সার্ভিস চার্জ, পানি ও অ্যাডভান্সের হিসাব</li>
                <li>এক ক্লিকে WhatsApp চ্যাট ও ভিজিট বুকিং</li>
            </ul>
            <div class="actions">
                <a class="primary w-full" href="{{ route('wanted.index') }}">বাসা পাচ্ছেন না? "বাসা চাই" পোস্ট দিন</a>
            </div>
        </aside>
    </div>
</section>

<div class="wrap">
    <form class="searchbox" method="get" action="{{ route('home') }}">
        <div class="field">
            <label for="district">জেলা</label>
            <select id="district" name="district">
                <option value="">সব জেলা</option>
                @foreach(config('tolet.districts') as $d)
                    <option value="{{ $d }}" @selected(request('district') === $d)>{{ $d }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="area">এলাকা / মহল্লা</label>
            <input id="area" name="area" value="{{ request('area') }}" placeholder="যেমন: মিরপুর, উত্তরা">
        </div>
        <div class="field">
            <label for="type">ভাড়ার ধরন</label>
            <select id="type" name="type">
                <option value="">সব ধরন</option>
                @foreach(config('tolet.types') as $t)
                    <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="tenant">কার জন্য</label>
            <select id="tenant" name="tenant">
                <option value="">সবাই</option>
                @foreach(config('tolet.tenant_preferences') as $key => $label)
                    <option value="{{ $key }}" @selected(request('tenant') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="max">সর্বোচ্চ ভাড়া (৳)</label>
            <input id="max" name="max" type="number" min="0" max="10000000" value="{{ request('max') }}" placeholder="২০০০০">
        </div>
        <button class="primary" type="submit">⌕ খুঁজুন</button>
    </form>

    <div class="chip-row" aria-label="কোন মাসের জন্য">
        <span class="chip-label">কোন মাসের জন্য:</span>
        <a class="chip {{ !request('month') ? 'active' : '' }}" href="{{ route('home', request()->except(['month', 'page'])) }}">সব মাস</a>
        @foreach($monthOptions ?? [] as $mKey => $mLabel)
            <a class="chip {{ request('month') === $mKey ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['month' => request('month') === $mKey ? null : $mKey])) }}">{{ $mKey === 'now' ? '✓ '.$mLabel : '📅 '.$mLabel }}</a>
        @endforeach
    </div>

    <div class="chip-row" aria-label="দ্রুত ফিল্টার">
        <span class="chip-label">দ্রুত ফিল্টার:</span>
        <a class="chip {{ request('owner_only') ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['owner_only' => request('owner_only') ? null : 1])) }}">✓ দালাল মুক্ত (মালিক নিজে)</a>
        <a class="chip {{ request('verified') ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['verified' => request('verified') ? null : 1])) }}">★ যাচাইকৃত</a>
        <a class="chip {{ request('gas') === 'line' ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['gas' => request('gas') === 'line' ? null : 'line'])) }}">🔥 লাইন গ্যাসসহ</a>
        <a class="chip {{ request('tenant') === 'bachelor_male' ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['tenant' => request('tenant') === 'bachelor_male' ? null : 'bachelor_male'])) }}">ব্যাচেলর (ছেলে)</a>
        <a class="chip {{ request('tenant') === 'bachelor_female' ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['tenant' => request('tenant') === 'bachelor_female' ? null : 'bachelor_female'])) }}">ব্যাচেলর (মেয়ে)</a>
    </div>

    <div class="chip-row" aria-label="জনপ্রিয় এলাকা">
        <span class="chip-label">জনপ্রিয় এলাকা:</span>
        @foreach(config('tolet.popular_areas') as $pa)
            <a class="chip" href="{{ route('home', array_filter(['district' => $pa['district'], 'area' => $pa['area']])) }}">{{ $pa['label'] }}</a>
        @endforeach
    </div>

    <section class="section">
        <div class="category-strip">
            <a class="category {{ !request('type') ? 'active' : '' }}" href="{{ route('home', request()->except(['type', 'page'])) }}">সব বিজ্ঞাপন</a>
            @foreach(config('tolet.types') as $t)
                <a class="category {{ request('type') === $t ? 'active' : '' }}" href="{{ route('home', array_merge(request()->except('page'), ['type' => $t])) }}">{{ $t }}</a>
            @endforeach
        </div>

        <div class="section-head">
            <div>
                <h2>ভাড়ার বিজ্ঞাপন</h2>
                <p class="sub">{{ $listings->total() }}টি বিজ্ঞাপন পাওয়া গেছে</p>
            </div>
            <form method="get" action="{{ route('home') }}" class="actions">
                @foreach(request()->only(['district', 'type', 'area', 'max', 'tenant', 'owner_only', 'verified', 'gas', 'month']) as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <select name="sort" class="sort" aria-label="সাজানোর ধরন">
                    <option value="new" @selected(request('sort') === 'new' || !request('sort'))>নতুন আগে</option>
                    <option value="popular" @selected(request('sort') === 'popular')>জনপ্রিয় আগে</option>
                    <option value="low" @selected(request('sort') === 'low')>কম ভাড়া আগে</option>
                    <option value="high" @selected(request('sort') === 'high')>বেশি ভাড়া আগে</option>
                </select>
                <button class="quiet small" type="submit">সাজান</button>
            </form>
        </div>

        @php($savedIds = auth()->check() ? auth()->user()->savedListings()->pluck('listings.id')->all() : [])
        @if($listings->count())
            <div class="cards">
                @foreach($listings as $l)
                    @include('listings.card')
                @endforeach
            </div>
            @include('listings.pagination')
        @else
            <div class="empty">
                <h2>কোনো বিজ্ঞাপন পাওয়া যায়নি</h2>
                <p>অন্য এলাকা, ধরন অথবা বাজেট দিয়ে আবার খুঁজুন — অথবা "বাসা চাই" বোর্ডে আপনার চাহিদা লিখুন।</p>
                <div class="actions" style="justify-content:center; margin-top:14px;">
                    <a class="quiet" href="{{ route('home') }}">ফিল্টার রিসেট</a>
                    <a class="quiet" href="{{ route('wanted.index') }}">বাসা চাই পোস্ট দিন</a>
                    <a class="primary" href="{{ route('listings.create') }}">ফ্রি বিজ্ঞাপন দিন</a>
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
