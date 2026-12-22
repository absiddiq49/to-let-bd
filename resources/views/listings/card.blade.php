<article class="card">
<div class="photo">
@if($l->photo)<img loading="lazy" src="{{ asset('storage/'.$l->photo) }}" alt="{{ $l->display_title }}">@else<span class="placeholder" aria-label="ছবি নেই">⌂</span>@endif
<span class="tag">{{ $l->type }}</span>
@auth
@if($l->isLive())
@php($isSaved=in_array($l->id,$savedIds ?? [],true))
<form method="post" action="{{ route($isSaved?'listings.unfavorite':'listings.favorite',$l) }}">@csrf @if($isSaved) @method('DELETE') @endif<button type="submit" aria-label="{{ $isSaved?'পছন্দ থেকে সরান':'পছন্দে রাখুন' }}" class="heart {{ $isSaved?'filled':'' }}">{{ $isSaved?'♥':'♡' }}</button></form>
@endif
@endauth
</div>
<div class="card-body"><div class="price">৳{{ number_format($l->rent) }} <span>/ মাস</span></div><h3><a href="{{ route('listings.show',$l) }}">{{ $l->display_title }}</a></h3><div class="place">⌖ {{ $l->area }}, {{ $l->district }}</div><div class="details">
@if($l->bedrooms!==null)<span>{{ $l->bedrooms }} বেড</span>@endif
@if($l->bathrooms!==null)<span>{{ $l->bathrooms }} বাথ</span>@endif
@if($l->size_sqft)<span>{{ number_format($l->size_sqft) }} বর্গফুট</span>@endif
</div></div>
<div class="card-foot"><span class="sub">{{ $l->available_from?'ভাড়া শুরু: '.$l->available_from->format('d-m-Y'):'সময় জানতে যোগাযোগ করুন' }}</span><a class="quiet small" href="{{ route('listings.show',$l) }}">বিস্তারিত</a></div>
@if($ownerView??false)
<div class="card-foot" style="display:block"><span class="pill {{ $l->display_status }}">{{ config('tolet.statuses')[$l->display_status]??$l->display_status }}</span>
@if($l->moderation_note)<p class="sub">{{ $l->moderation_note }}</p>@endif
<div class="owner-actions spaced"><a class="quiet" href="{{ route('listings.edit',$l) }}">সম্পাদনা</a>
@if(in_array($l->display_status,['rented','expired','rejected']))<form method="post" action="{{ route('listings.renew',$l) }}">@csrf<button class="primary">পুনঃপ্রকাশ</button></form>
@elseif($l->status!=='rented')<form method="post" action="{{ route('listings.rented',$l) }}">@csrf<button class="quiet">ভাড়া হয়েছে</button></form>@endif
<form method="post" data-confirm="বিজ্ঞাপনটি মুছে ফেলবেন?" action="{{ route('listings.destroy',$l) }}">@csrf @method('DELETE')<button class="danger">মুছুন</button></form></div></div>
@endif
</article>
