@extends('layout')
@section('body')
<div class="auth-shell"><div class="panel"><h1>অ্যাডমিন লগইন</h1><p class="sub">শুধুমাত্র অনুমোদিত প্রশাসক। পাসওয়ার্ড এবং মোবাইল যাচাই প্রয়োজন।</p>
<form method="post" action="{{ route('admin.password') }}">@csrf<div class="field"><label for="email">ইমেইল</label><input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required></div><div class="field"><label for="password">পাসওয়ার্ড</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><button class="primary">যাচাইকরণ কোড পাঠান</button></form>
@if(session('admin_challenge'))<form method="post" class="spaced" action="{{ route('admin.verify') }}">@csrf<div class="field"><label for="code">মোবাইলে পাঠানো ৬ সংখ্যার কোড</label><input id="code" name="code" type="text" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" autocomplete="one-time-code" required></div><button class="primary">অ্যাডমিন লগইন</button></form>@endif</div></div>
@endsection
