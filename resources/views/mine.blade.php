@extends('layout')
@section('body')
<div class="wrap page"><div class="page-title"><div><h1>আমার বিজ্ঞাপন</h1><p class="sub">বিজ্ঞাপনের অবস্থা দেখুন ও হালনাগাদ করুন।</p></div><a class="primary" href="{{ route('listings.create') }}">＋ নতুন বিজ্ঞাপন</a></div><div class="tabbar"><a class="{{ !request('status')?'active':'' }}" href="{{ route('mine') }}">সব</a>@foreach(config('tolet.statuses') as $s=>$label)<a class="{{ request('status')===$s?'active':'' }}" href="{{ route('mine',['status'=>$s]) }}">{{ $label }}</a>@endforeach</div>
@php($ownerView=true)
@if($listings->count())<div class="cards">@foreach($listings as $l)@include('listings.card')@endforeach</div>@include('listings.pagination')@else<div class="empty"><h2>কোনো বিজ্ঞাপন নেই</h2><p>নতুন বিজ্ঞাপন দিন অথবা অন্য অবস্থা বাছুন।</p><a class="primary" href="{{ route('listings.create') }}">বিজ্ঞাপন দিন</a></div>@endif</div>
@endsection
