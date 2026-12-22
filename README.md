# টু-লেট: Laravel starter (Windows PowerShell)

লাগবে: PHP 8.2+, Composer, MySQL (Laragon দিলে সব একসাথে পাবেন)।

1. composer create-project laravel/laravel tolet
2. cd tolet
3. composer require filament/filament:"~5.0"
4. php artisan filament:install --panels
5. এই zip-এর app, database, resources, routes ফোল্ডার tolet-এ কপি করুন (replace দিন)
6. .env-এ: APP_ENV=local, DB_CONNECTION=mysql, DB_DATABASE=tolet, DB_USERNAME, DB_PASSWORD
7. php artisan migrate
8. php artisan make:filament-user
9. php artisan tinker
   App\Models\User::where('email','আপনার ইমেইল')->first()->forceFill(['role'=>'admin'])->save();
10. php artisan serve

- লগইন: http://127.0.0.1:8000/login (OTP কোড storage/logs/laravel.log ফাইলে)
- অ্যাডমিন: http://127.0.0.1:8000/admin

Live করার আগে: SMS gateway, APP_DEBUG=false, HTTPS, অ্যাডমিন 2FA, backup।
