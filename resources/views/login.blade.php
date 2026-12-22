@extends('layout')
@section('body')
<div class="auth-shell"><div class="panel"><h1>মোবাইল নম্বর দিয়ে লগইন</h1><p class="sub">আপনার নম্বর যাচাই করুন — আলাদা পাসওয়ার্ড লাগবে না।</p><form method="post" action="{{ route('otp.send') }}">@csrf<div class="field"><label for="phone">মোবাইল নম্বর</label><input name="phone" id="phone" inputmode="numeric" autocomplete="tel" pattern="01[3-9][0-9]{8}" maxlength="11" value="{{ old('phone',session('otp_phone')) }}" placeholder="01XXXXXXXXX" required></div><button class="primary">{{ session('otp_phone')?'কোড আবার পাঠান':'কোড পাঠান' }}</button></form>
@if(session('otp_phone'))<form class="spaced" method="post" action="{{ route('otp.verify') }}">@csrf<div class="field"><label for="code">৬ সংখ্যার যাচাইকরণ কোড</label><input name="code" id="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" placeholder="000000" required></div><button class="primary">লগইন</button></form>@endif
<p class="sub spaced">আপনার ফোন নম্বর দিয়ে আপনার বিজ্ঞাপনের যোগাযোগ সম্ভব হবে।</p></div></div>
@endsection
