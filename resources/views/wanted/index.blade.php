@extends('layout')
@section('title', 'বাসা চাই বোর্ড | টু-লেট খুঁজি')
@section('meta_description', 'আপনার পছন্দের এলাকা ও বাজেট অনুযায়ী বাসা চাই পোস্ট দিন। সরাসরি বাড়ির মালিকরা আপনার সাথে যোগাযোগ করবেন।')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>"বাসা চাই" বোর্ড</h1>
            <p class="sub">পছন্দের বাসা খুঁজে না পেলে আপনার চাহিদা লিখে রাখুন — বাড়ির মালিকরা সরাসরি যোগাযোগ করবেন।</p>
        </div>
        <a class="quiet small" href="{{ route('home') }}">← সব ভাড়ার বিজ্ঞাপন</a>
    </div>

    <div class="wanted-layout">
        <div>
            <form method="get" action="{{ route('wanted.index') }}" class="panel review-tools">
                <select name="district" class="sort">
                    <option value="">সব জেলা</option>
                    @foreach(config('tolet.districts') as $d)
                        <option value="{{ $d }}" @selected(request('district') === $d)>{{ $d }}</option>
                    @endforeach
                </select>
                <select name="type" class="sort">
                    <option value="">সব ধরন</option>
                    @foreach(config('tolet.types') as $t)
                        <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                <button class="quiet small" type="submit">ফিল্টার</button>
            </form>

            @forelse($posts as $p)
                <article class="wanted-card">
                    <div class="actions" style="justify-content:space-between;">
                        <div class="actions">
                            <span class="pill active">{{ $p->type }}</span>
                            @if($p->tenant_preference && isset(config('tolet.tenant_preferences')[$p->tenant_preference]))
                                <span class="pill" style="background:var(--blue-bg);color:var(--blue-ink);">{{ config('tolet.tenant_preferences')[$p->tenant_preference] }}</span>
                            @endif
                        </div>
                        <b class="accent">বাজেট: সর্বোচ্চ ৳{{ number_format($p->max_budget) }}</b>
                    </div>
                    <h3>{{ $p->title }}</h3>
                    <div class="place">⌖ {{ $p->area }}, {{ $p->district }} @if($p->bedrooms) · {{ $p->bedrooms }} বেড @endif @if($p->move_in_date) · ওঠার তারিখ: {{ $p->move_in_date->format('d-m-Y') }} @endif</div>
                    @if($p->details)
                        <p class="summary" style="margin:8px 0;">{{ $p->details }}</p>
                    @endif
                    <div class="actions" style="justify-content:space-between; margin-top:10px; border-top:1px solid var(--line); padding-top:10px;">
                        @auth
                            <span class="sub">যোগাযোগ: <b>{{ $p->user->phone }}</b></span>
                            @if(auth()->id() === $p->user_id)
                                <div class="actions">
                                    <form method="post" action="{{ route('wanted.close', $p) }}">@csrf<button class="quiet small">বাসা পেয়েছি</button></form>
                                    <form method="post" data-confirm="পোস্টটি মুছে ফেলবেন?" action="{{ route('wanted.destroy', $p) }}">@csrf @method('DELETE')<button class="danger small">মুছুন</button></form>
                                </div>
                            @elseif($p->user->phone)
                                <a class="contact-btn call compact" href="tel:{{ $p->user->phone }}">
                                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>কল করুন</span>
                                </a>
                            @endif
                        @else
                            <a class="text-link" href="{{ route('login') }}">ফোন নম্বর দেখতে লগইন করুন →</a>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="empty">
                    <h2>এখনও কোনো "বাসা চাই" পোস্ট নেই</h2>
                    <p>পাশের ফর্মটি পূরণ করে আপনার চাহিদা প্রকাশ করুন।</p>
                </div>
            @endforelse

            @if($posts->hasPages())
                <div class="pagination">
                    @if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">আগের পাতা</a>@else<span></span>@endif
                    <span>{{ $posts->currentPage() }} / {{ $posts->lastPage() }}</span>
                    @if($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">পরের পাতা</a>@else<span></span>@endif
                </div>
            @endif
        </div>

        <aside class="panel">
            <h2 style="margin:0 0 6px;font-size:21px;">আপনার চাহিদা পোস্ট করুন</h2>
            @auth
                <form method="post" action="{{ route('wanted.store') }}" class="form-grid" style="margin-top:12px;">
                    @csrf
                    <div class="field wide">
                        <label for="w_title">শিরোনাম *</label>
                        <input id="w_title" name="title" required maxlength="120" placeholder="যেমন: মিরপুরে ২ বেডের ফ্যামিলি বাসা চাই">
                    </div>
                    <div class="field">
                        <label for="w_district">জেলা *</label>
                        <select id="w_district" name="district" required>
                            @foreach(config('tolet.districts') as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="w_area">এলাকা *</label>
                        <input id="w_area" name="area" required maxlength="100" placeholder="মিরপুর ১১/১২">
                    </div>
                    <div class="field">
                        <label for="w_type">ধরন *</label>
                        <select id="w_type" name="type" required>
                            @foreach(config('tolet.types') as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="w_tenant">ভাড়াটিয়ার ধরন</label>
                        <select id="w_tenant" name="tenant_preference">
                            <option value="">বাছুন</option>
                            @foreach(config('tolet.tenant_preferences') as $k => $label)
                                <option value="{{ $k }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="w_budget">সর্বোচ্চ বাজেট (৳) *</label>
                        <input id="w_budget" name="max_budget" type="number" min="500" max="10000000" required placeholder="১৫০০০">
                    </div>
                    <div class="field">
                        <label for="w_bed">বেডরুম (ঐচ্ছিক)</label>
                        <input id="w_bed" name="bedrooms" type="number" min="0" max="20">
                    </div>
                    <div class="field wide">
                        <label for="w_date">কবে উঠতে চান</label>
                        <input id="w_date" name="move_in_date" type="date">
                    </div>
                    <div class="field wide">
                        <label for="w_details">বিস্তারিত</label>
                        <textarea id="w_details" name="details" maxlength="1000" placeholder="লিফট, গ্যাস, পার্কিং ইত্যাদি প্রয়োজন..."></textarea>
                    </div>
                    <div class="wide">
                        <button class="primary w-full" type="submit">পোস্ট প্রকাশ করুন</button>
                    </div>
                </form>
            @else
                <p class="sub">পোস্ট দিতে অনুগ্রহ করে মোবাইল নম্বর দিয়ে লগইন করুন।</p>
                <a class="primary w-full spaced" href="{{ route('login') }}">লগইন করুন</a>
            @endauth
        </aside>
    </div>
</div>
@endsection
