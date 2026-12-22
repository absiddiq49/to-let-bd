@extends('layout')
@section('body')
<form class="grid">
<select name="district"><option value="">সব জেলা</option>@foreach(config('tolet.districts') as $d)<option @selected(request('district')===$d)>{{ $d }}</option>@endforeach</select>
<select name="type"><option value="">সব ধরন</option>@foreach(config('tolet.types') as $t)<option @selected(request('type')===$t)>{{ $t }}</option>@endforeach</select>
<input name="area" value="{{ request('area') }}" placeholder="এলাকা"><input name="max" type="number" value="{{ request('max') }}" placeholder="সর্বোচ্চ ভাড়া"><button>খুঁজুন</button>
</form><br>
<div class="grid">
@forelse($listings as $l)
<article>
@if($l->photo)<img src="{{ asset('storage/'.$l->photo) }}" alt="{{ $l->area }}">@endif
<div class="price">৳{{ number_format($l->rent) }} / মাস</div>{{ $l->type }}<br>{{ $l->area }}, {{ $l->district }}<br>
@auth <a href="tel:{{ $l->user->phone }}">{{ $l->user->phone }}</a>
<form method="post" action="/listings/{{ $l->id }}/report">@csrf<button>রিপোর্ট</button></form>
@else <a href="/login">নম্বর দেখতে লগইন করুন</a> @endauth
</article>
@empty <p>কোনো বিজ্ঞাপন পাওয়া যায়নি।</p> @endforelse
</div>
<p>@if($listings->previousPageUrl())<a href="{{ $listings->previousPageUrl() }}">আগের পাতা</a>@endif @if($listings->nextPageUrl())<a href="{{ $listings->nextPageUrl() }}">পরের পাতা</a>@endif</p>
@endsection
