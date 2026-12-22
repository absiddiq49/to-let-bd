@extends('layout')
@section('body')
<section class="hero"><div class="wrap hero-inner"><div><div class="hero-label">বাংলাদেশের সকল জেলার জন্য</div><h1>নতুন ঠিকানা খুঁজুন,<br><span>নিজের মতো করে।</span></h1><p>বাসা, রুম, সাবলেট কিংবা অফিস — আপনার এলাকার ভাড়া এক জায়গায়।</p></div><div class="hero-photo" aria-hidden="true">⌂</div></div></section>
<div class="wrap"><form class="searchbox" method="get" action="{{ route('home') }}">
<div class="field"><label for="district">জেলা</label><select id="district" name="district"><option value="">সব জেলা</option>@foreach(config('tolet.districts') as $d)<option @selected(request('district')===$d)>{{ $d }}</option>@endforeach</select></div>
<div class="field"><label for="area">এলাকা / মহল্লা</label><input id="area" name="area" value="{{ request('area') }}" placeholder="যেমন: মিরপুর, উত্তরা"></div>
<div class="field"><label for="type">ভাড়ার ধরন</label><select id="type" name="type"><option value="">সব ধরন</option>@foreach(config('tolet.types') as $t)<option @selected(request('type')===$t)>{{ $t }}</option>@endforeach</select></div>
<div class="field"><label for="max">সর্বোচ্চ ভাড়া (৳)</label><input id="max" name="max" type="number" min="0" max="10000000" value="{{ request('max') }}" placeholder="২০০০০"></div><button class="primary">⌕ খুঁজুন</button>
</form><section class="section">
<div class="category-strip"><a class="category {{ !request('type')?'active':'' }}" href="{{ route('home',request()->except(['type','page'])) }}">সব বিজ্ঞাপন</a>@foreach(config('tolet.types') as $t)<a class="category {{ request('type')===$t?'active':'' }}" href="{{ route('home',array_merge(request()->except('page'),['type'=>$t])) }}">{{ $t }}</a>@endforeach</div>
<div class="section-head"><div><h2>ভাড়ার বিজ্ঞাপন</h2><p class="sub">{{ $listings->total() }}টি বিজ্ঞাপন পাওয়া গেছে</p></div><form method="get" action="{{ route('home') }}">@foreach(request()->only(['district','type','area','max']) as $k=>$v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach<select name="sort" class="sort" aria-label="সাজানোর ধরন"><option value="new" @selected(request('sort')==='new')>নতুন আগে</option><option value="low" @selected(request('sort')==='low')>কম ভাড়া আগে</option><option value="high" @selected(request('sort')==='high')>বেশি ভাড়া আগে</option></select> <button class="quiet small">সাজান</button></form></div>
@php($savedIds=auth()->check()?auth()->user()->savedListings()->pluck('listings.id')->all():[])
@if($listings->count())<div class="cards">@foreach($listings as $l)@include('listings.card')@endforeach</div>@include('listings.pagination')@else<div class="empty"><h2>কোনো বিজ্ঞাপন পাওয়া যায়নি</h2><p>অন্য এলাকা অথবা বাজেট দিয়ে আবার খুঁজুন।</p><a class="quiet" href="{{ route('home') }}">ফিল্টার রিসেট</a> <a class="primary" href="{{ route('listings.create') }}">বিজ্ঞাপন দিন</a></div>@endif
</section></div>
@endsection
