@extends('layout')
@section('body')
<form method="post" action="/otp/send">@csrf <input name="phone" placeholder="01XXXXXXXXX" required> <button>কোড পাঠান</button></form><br>
<form method="post" action="/otp/verify">@csrf <input name="code" inputmode="numeric" placeholder="৬ সংখ্যার কোড" required> <button>লগইন</button></form>
@endsection
