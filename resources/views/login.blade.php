<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>লগইন</title>
<body style="font-family:sans-serif;max-width:360px;margin:40px auto;padding:0 16px">
<p>{{ session('ok') }} {{ $errors->first() }}</p>
<form method="post" action="/otp/send">@csrf <input name="phone" placeholder="01XXXXXXXXX" required> <button>কোড পাঠান</button></form>
<br>
<form method="post" action="/otp/verify">@csrf <input name="code" placeholder="৬ সংখ্যার কোড" required> <button>লগইন</button></form>
