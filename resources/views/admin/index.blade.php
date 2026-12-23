@extends('layout')
@section('title', 'অ্যাডমিন ড্যাশবোর্ড | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>অ্যাডমিন ড্যাশবোর্ড</h1>
            <p class="sub">বিজ্ঞাপন অনুমোদন, যাচাইকৃত ব্যাজ, ফিচার্ড পিন, রিপোর্ট ও বাসা চাই ব্যবস্থাপনা।</p>
        </div>
        <div class="actions">
            <a class="quiet small" href="{{ route('admin.wanted') }}">বাসা চাই ({{ $stats['wanted'] ?? 0 }})</a>
            <a class="quiet small" href="{{ route('admin.logs') }}">কার্যক্রম লগ</a>
            <a class="primary small" href="{{ route('home') }}">পাবলিক ভিউ</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat"><span>পর্যালোচনার অপেক্ষায়</span><b class="metric-amber">{{ $stats['pending'] }}</b></div>
        <div class="stat"><span>প্রকাশিত (লাইভ)</span><b class="accent">{{ $stats['approved'] }}</b></div>
        <div class="stat"><span>যাচাইকৃত বিজ্ঞাপন</span><b class="metric-blue">{{ $stats['verified'] ?? 0 }}</b></div>
        <div class="stat"><span>রিপোর্টকৃত বিজ্ঞাপন</span><b class="metric-red">{{ $stats['reported'] }}</b></div>
        <div class="stat"><span>ফিচার্ড বিজ্ঞাপন</span><b>{{ $stats['featured'] ?? 0 }}</b></div>
        <div class="stat"><span>নিবন্ধিত ব্যবহারকারী</span><b>{{ $stats['users'] }}</b></div>
        <div class="stat"><span>অপেক্ষমাণ ভিজিট</span><b>{{ $stats['visits'] ?? 0 }}</b></div>
        <div class="stat"><span>সক্রিয় বাসা চাই</span><b>{{ $stats['wanted'] ?? 0 }}</b></div>
    </div>

    <div class="admin-layout">
        <aside class="side panel">
            @foreach(config('tolet.statuses') + ['verified' => 'যাচাইকৃত', 'reported' => 'রিপোর্টকৃত'] as $s => $label)
                <a class="{{ $status === $s ? 'active' : '' }}" href="{{ route('admin.index', ['status' => $s]) }}">
                    <span>{{ $label }}</span>
                </a>
            @endforeach
            <hr style="border:0;border-top:1px solid var(--line);margin:8px 0;">
            <a href="{{ route('admin.wanted') }}">বাসা চাই পোস্ট</a>
            <a href="{{ route('admin.logs') }}">মডারেশন লগ</a>
        </aside>

        <section class="panel">
            <form class="review-tools" action="{{ route('admin.index') }}">
                <input type="hidden" name="status" value="{{ $status }}">
                <input name="q" value="{{ request('q') }}" placeholder="এলাকা, শিরোনাম অথবা জেলা লিখে খুঁজুন...">
                <button class="quiet small" type="submit">খুঁজুন</button>
            </form>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>বিজ্ঞাপন</th>
                            <th>ভাড়া</th>
                            <th>পরিচয় / ব্যাজ</th>
                            <th>অবস্থা</th>
                            <th>রিপোর্ট</th>
                            <th>ব্যবস্থা</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listings as $l)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.review', $l) }}">{{ $l->display_title }}</a><br>
                                    <span class="sub">{{ $l->area }}, {{ $l->district }} · {{ $l->type }} · 👁 {{ $l->views_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <b>৳{{ number_format($l->rent) }}</b>
                                    @if($l->service_charge)<br><span class="sub">+৳{{ number_format($l->service_charge) }}</span>@endif
                                </td>
                                <td>
                                    <span class="pill {{ ($l->owner_type ?? 'owner') === 'owner' ? 'approved' : 'pending' }}">
                                        {{ ($l->owner_type ?? 'owner') === 'owner' ? 'মালিক' : 'ব্রোকার' }}
                                    </span>
                                    @if($l->is_verified)<span class="pill verified-pill">যাচাইকৃত</span>@endif
                                    @if($l->is_featured)<span class="pill featured-pill">ফিচার্ড</span>@endif
                                </td>
                                <td><span class="pill {{ $l->display_status }}">{{ config('tolet.statuses')[$l->display_status] }}</span></td>
                                <td>
                                    @if($l->open_reports_count > 0)
                                        <span class="pill rejected">{{ $l->open_reports_count }}টি</span>
                                    @else
                                        <span class="sub">০</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="quiet small" href="{{ route('admin.review', $l) }}">পর্যালোচনা</a>
                                        <form method="post" action="{{ route('admin.toggle-verify', $l) }}">
                                            @csrf
                                            <button class="quiet small" type="submit">{{ $l->is_verified ? 'আনভেরিফাই' : 'ভেরিফাই' }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;padding:30px;">এই তালিকায় কোনো বিজ্ঞাপন নেই।</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('listings.pagination')
        </section>
    </div>
</div>
@endsection
