@extends('layout')
@section('body')
<div class="grid">@forelse($listings as $l)
<article><div class="price">৳{{ number_format($l->rent) }}</div>{{ $l->area }}, {{ $l->district }}<br>অবস্থা: {{ ['pending'=>'অপেক্ষমাণ','approved'=>'অনুমোদিত','rejected'=>'বাতিল'][$l->status] }}
@if($l->expires_at?->isPast()) (মেয়াদ শেষ) @endif
<form method="post" action="/listings/{{ $l->id }}">@csrf @method('DELETE')<button>মুছুন</button></form></article>
@empty <p>আপনার কোনো বিজ্ঞাপন নেই।</p>@endforelse</div>
@endsection
