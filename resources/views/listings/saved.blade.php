@extends('layout')
@section('body')
<div class="wrap page"><div class="page-title"><div><h1>পছন্দের তালিকা</h1><p class="sub">পরে দেখার জন্য সংরক্ষণ করা বিজ্ঞাপন।</p></div><a class="primary" href="{{ route('home') }}">আরও বাসা খুঁজুন</a></div>
@php($savedIds=$listings->pluck('id')->all())
@if($listings->count())<div class="cards">@foreach($listings as $l)@include('listings.card')@endforeach</div>@include('listings.pagination')@else<div class="empty"><h2>এখনও কোনো বিজ্ঞাপন সংরক্ষণ করেননি</h2><p>বিজ্ঞাপনের পাশে হৃদয় চিহ্নে ক্লিক করুন।</p></div>@endif</div>
@endsection
