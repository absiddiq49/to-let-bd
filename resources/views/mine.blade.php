@extends('layout')
@section('title', 'আমার বিজ্ঞাপন | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>আমার বিজ্ঞাপন</h1>
            <p class="sub">আপনার সব বিজ্ঞাপনের অবস্থা, ভিউ ও ভিজিট অনুরোধ এখানে পরিচালনা করুন।</p>
        </div>
        <div class="actions">
            <a class="quiet" href="{{ route('visits.index') }}">ভিজিট অনুরোধ</a>
            <a class="primary" href="{{ route('listings.create') }}">＋ নতুন বিজ্ঞাপন</a>
        </div>
    </div>

    @if(isset($ownerStats))
        <div class="stats">
            <div class="stat"><span>মোট বিজ্ঞাপন</span><b>{{ $ownerStats['total'] }}</b></div>
            <div class="stat"><span>প্রকাশিত (লাইভ)</span><b class="accent">{{ $ownerStats['live'] }}</b></div>
            <div class="stat"><span>মোট দেখা হয়েছে</span><b class="metric-blue">{{ number_format($ownerStats['views']) }}</b></div>
            <div class="stat"><span>নতুন ভিজিট অনুরোধ</span><b class="metric-amber">{{ $ownerStats['pending_visits'] }}</b></div>
        </div>
    @endif

    <div class="tabbar">
        <a class="{{ !request('status') ? 'active' : '' }}" href="{{ route('mine') }}">সব</a>
        @foreach(config('tolet.statuses') as $s => $label)
            <a class="{{ request('status') === $s ? 'active' : '' }}" href="{{ route('mine', ['status' => $s]) }}">{{ $label }}</a>
        @endforeach
    </div>

    @php($ownerView = true)
    @if($listings->count())
        <div class="cards">
            @foreach($listings as $l)
                @include('listings.card')
            @endforeach
        </div>
        @include('listings.pagination')
    @else
        <div class="empty">
            <h2>কোনো বিজ্ঞাপন নেই</h2>
            <p>নতুন বিজ্ঞাপন দিন অথবা অন্য অবস্থা বাছুন।</p>
            <a class="primary" href="{{ route('listings.create') }}">ফ্রি বিজ্ঞাপন দিন</a>
        </div>
    @endif
</div>
@endsection
