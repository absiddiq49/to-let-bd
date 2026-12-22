<!doctype html>
<html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>টু-লেট বাংলাদেশ</title>
<style>
body{margin:0;background:#f3f6f4;color:#14231c;font:16px/1.55 'Hind Siliguri',sans-serif}
main{max-width:960px;margin:auto;padding:16px}
nav{display:flex;gap:14px;flex-wrap:wrap;align-items:center}nav b{margin-right:auto;font-size:22px}a{color:#0d5c46}
.grid{display:grid;gap:12px;grid-template-columns:repeat(auto-fill,minmax(210px,1fr))}
input,select,button{font:inherit;padding:10px;border:1px solid #c5d3cb;border-radius:8px;box-sizing:border-box;max-width:100%}
button{background:#0d5c46;color:#fff;cursor:pointer}
article{background:#fff;border:1px solid #d5dfd9;border-radius:12px;padding:14px}
article img{width:100%;height:150px;object-fit:cover;border-radius:8px}
.price{font-size:22px;font-weight:700;color:#0d5c46}
</style></head><body><main>
<nav><b>টু-লেট বাংলাদেশ</b><a href="/">বাসা খুঁজুন</a><a href="/post">বিজ্ঞাপন দিন</a>
@auth <a href="/mine">আমার বিজ্ঞাপন</a><form method="post" action="/logout">@csrf<button>লগআউট</button></form>
@else <a href="/login">লগইন</a> @endauth</nav>
<p role="status">{{ session('ok') }} {{ $errors->first() }}</p>
@yield('body')
</main></body></html>
