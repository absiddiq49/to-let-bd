# টু-লেট বাংলাদেশ

লাগবে: PHP 8.2+, Composer, MySQL, Git (Laragon সুবিধাজনক)।

1. `powershell -ExecutionPolicy Bypass -File .\setup.ps1`
2. `cd ..\tolet-app`, তারপর MySQL-এ `tolet` database বানান
3. `.env`: APP_ENV=local, DB_CONNECTION=mysql, DB_DATABASE=tolet, DB_USERNAME=root, DB_PASSWORD=
4. `php artisan migrate`
5. `php artisan make:filament-user`
6. `php artisan tinker` → `App\Models\User::where('email','আপনার ইমেইল')->first()->forceFill(['role'=>'admin'])->save();`
7. `php artisan serve` → http://127.0.0.1:8000 এবং /admin
8. OTP কোড: storage/logs/laravel.log

## Live করার আগে
APP_ENV=production, APP_DEBUG=false, HTTPS, SMS_URL ও SMS_API_KEY, অ্যাডমিন 2FA, প্রতিদিন backup, privacy policy।
