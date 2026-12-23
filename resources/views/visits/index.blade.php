@extends('layout')
@section('title', 'ভিজিট অনুরোধ | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>বাসা দেখার (ভিজিট) অনুরোধ</h1>
            <p class="sub">মালিক হিসেবে আগত অনুরোধ নিশ্চিত/বাতিল করুন এবং আপনার পাঠানো অনুরোধের অবস্থা দেখুন।</p>
        </div>
        <a class="quiet small" href="{{ route('mine') }}">আমার বিজ্ঞাপন</a>
    </div>

    <div class="panel">
        <h2 style="margin-top:0;font-size:21px;">আমার বিজ্ঞাপনে আগত ভিজিট অনুরোধ ({{ $incoming->total() }})</h2>
        @if($incoming->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>বিজ্ঞাপন</th>
                            <th>আগ্রহী ভাড়াটিয়া</th>
                            <th>তারিখ ও সময়</th>
                            <th>বার্তা</th>
                            <th>অবস্থা</th>
                            <th>ব্যবস্থা</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($incoming as $v)
                            <tr>
                                <td><a href="{{ route('listings.show', $v->listing) }}">{{ $v->listing->display_title }}</a></td>
                                <td>{{ $v->user->name }}<br><span class="sub">{{ $v->user->phone }}</span></td>
                                <td>{{ $v->preferred_date->format('d-m-Y') }}<br><span class="sub">{{ config('tolet.visit_times')[$v->preferred_time] ?? $v->preferred_time }}</span></td>
                                <td style="max-width:220px;">{{ $v->message ?: '—' }}</td>
                                <td><span class="pill {{ $v->status }}">{{ config('tolet.visit_statuses')[$v->status] ?? $v->status }}</span></td>
                                <td>
                                    @if($v->status === 'pending')
                                        <div class="actions">
                                            <form method="post" action="{{ route('visits.respond', $v) }}">@csrf<input type="hidden" name="status" value="accepted"><button class="primary small">নিশ্চিত</button></form>
                                            <form method="post" action="{{ route('visits.respond', $v) }}">@csrf<input type="hidden" name="status" value="declined"><button class="danger small">বাতিল</button></form>
                                        </div>
                                    @else
                                        <span class="sub">{{ $v->owner_note ?: 'সম্পন্ন' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="sub">এখনও কোনো ভিজিট অনুরোধ আসেনি।</p>
        @endif
    </div>

    <div class="panel spaced">
        <h2 style="margin-top:0;font-size:21px;">আমার পাঠানো ভিজিট অনুরোধ ({{ $sent->total() }})</h2>
        @if($sent->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>বিজ্ঞাপন</th>
                            <th>তারিখ ও সময়</th>
                            <th>অবস্থা</th>
                            <th>মালিকের ফোন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sent as $v)
                            <tr>
                                <td><a href="{{ route('listings.show', $v->listing) }}">{{ $v->listing->display_title }}</a><br><span class="sub">{{ $v->listing->area }}, {{ $v->listing->district }}</span></td>
                                <td>{{ $v->preferred_date->format('d-m-Y') }}<br><span class="sub">{{ config('tolet.visit_times')[$v->preferred_time] ?? $v->preferred_time }}</span></td>
                                <td><span class="pill {{ $v->status }}">{{ config('tolet.visit_statuses')[$v->status] ?? $v->status }}</span></td>
                                <td>{{ $v->listing->user->phone ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="sub">আপনি এখনও কোনো বাসা দেখার অনুরোধ পাঠাননি।</p>
        @endif
    </div>
</div>
@endsection
