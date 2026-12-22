@extends('layout')
@section('title',$listing->exists?'বিজ্ঞাপন সম্পাদনা | ToLet BD':'নতুন বিজ্ঞাপন | ToLet BD')
@section('body')
<div class="wrap page"><div class="page-title"><div><h1>{{ $listing->exists?'বিজ্ঞাপন সম্পাদনা':'নতুন বিজ্ঞাপন দিন' }}</h1><p class="sub">সঠিক তথ্য দিয়ে ভাড়াটিয়াকে সহজে সম্পত্তি খুঁজে পেতে সাহায্য করুন।</p></div><a class="quiet" href="{{ route('mine') }}">আমার বিজ্ঞাপন</a></div>
<div class="form-layout"><form method="post" action="{{ $listing->exists?route('listings.update',$listing):route('listings.store') }}" enctype="multipart/form-data" class="panel form-grid">@csrf @if($listing->exists) @method('PUT') @endif
<div class="field wide"><label for="title">বিজ্ঞাপনের শিরোনাম *</label><input id="title" name="title" value="{{ old('title',$listing->title) }}" required maxlength="120" placeholder="যেমন: মিরপুরে ৩ বেডের ফ্যামিলি বাসা"></div>
<div class="field"><label for="district">জেলা *</label><select id="district" name="district" required><option value="">জেলা বাছুন</option>@foreach(config('tolet.districts') as $d)<option @selected(old('district',$listing->district)===$d)>{{ $d }}</option>@endforeach</select></div>
<div class="field"><label for="area">এলাকা / ঠিকানা *</label><input id="area" name="area" value="{{ old('area',$listing->area) }}" required maxlength="100" placeholder="মহল্লা / রোড"></div>
<div class="field"><label for="type">ভাড়ার ধরন *</label><select id="type" name="type" required><option value="">ধরন বাছুন</option>@foreach(config('tolet.types') as $t)<option @selected(old('type',$listing->type)===$t)>{{ $t }}</option>@endforeach</select></div>
<div class="field"><label for="rent">মাসিক ভাড়া (৳) *</label><input id="rent" name="rent" type="number" min="1" max="10000000" value="{{ old('rent',$listing->rent) }}" required></div>
<div class="field"><label for="service_charge">সার্ভিস চার্জ (৳)</label><input id="service_charge" name="service_charge" type="number" min="0" max="1000000" value="{{ old('service_charge',$listing->service_charge) }}"></div>
<div class="field"><label for="available_from">কবে থেকে ভাড়া</label><input id="available_from" type="date" name="available_from" value="{{ old('available_from',$listing->available_from?->format('Y-m-d')) }}"></div>
<div class="field"><label for="bedrooms">বেডরুম</label><input id="bedrooms" name="bedrooms" type="number" min="0" max="50" value="{{ old('bedrooms',$listing->bedrooms) }}"></div>
<div class="field"><label for="bathrooms">বাথরুম</label><input id="bathrooms" name="bathrooms" type="number" min="0" max="50" value="{{ old('bathrooms',$listing->bathrooms) }}"></div>
<div class="field"><label for="size_sqft">আয়তন (বর্গফুট)</label><input id="size_sqft" name="size_sqft" type="number" min="1" max="1000000" value="{{ old('size_sqft',$listing->size_sqft) }}"></div>
<div class="field"><label for="features">সুবিধা</label><input id="features" name="features" maxlength="250" value="{{ old('features',$listing->features) }}" placeholder="লিফট, গ্যাস, পার্কিং"></div>
<div class="field wide"><label for="description">বিস্তারিত বিবরণ</label><textarea id="description" name="description" maxlength="3000" placeholder="পানি, গ্যাস, বিদ্যুৎ, অন্যান্য শর্ত...">{{ old('description',$listing->description) }}</textarea></div>
<div class="field wide"><label for="photo">সম্পত্তির ছবি (JPG, PNG, WebP; সর্বোচ্চ ২ MB)</label><input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"><img id="photo-preview" alt="ছবির প্রিভিউ" style="max-height:180px;max-width:100%;margin-top:10px" @if($listing->photo)src="{{ asset('storage/'.$listing->photo) }}" @else hidden @endif></div>
<div class="wide actions"><button class="primary">পর্যালোচনার জন্য জমা দিন</button><a class="quiet" href="{{ route('mine') }}">বাতিল</a></div></form>
<aside class="note"><h3>ভালো বিজ্ঞাপনের জন্য</h3><p>✓ প্রকৃত ভাড়ার পরিমাণ ও এলাকা লিখুন।</p><p>✓ সম্পত্তির বাস্তব ছবি ব্যবহার করুন।</p><p>✓ সার্ভিস চার্জ ও সুবিধা উল্লেখ করুন।</p><hr><p>অ্যাডমিন অনুমোদনের পর ৩০ দিনের জন্য বিজ্ঞাপন প্রকাশিত হবে। আপনার OTP-যাচাইকৃত ফোন নম্বর কেবল লগইন করা ব্যবহারকারীরা দেখতে পারবেন।</p></aside></div></div>
@endsection
