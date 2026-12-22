# ToLet BD — টু-লেট বাংলাদেশ

A Bengali-first rental marketplace for Bangladesh, based on the original ToLet BD Laravel starter. Browse all 64 districts and the five original rental categories, filter by area and rent, view property details, and sign in by SMS OTP. Owners can create, edit, mark rented, renew, delete and monitor listings. Admins authenticate via email/password plus SMS OTP, review listings and reports, and see moderation history. Approved ads expire after 30 days.

## Local installation
Requirements: PHP 8.2+, Composer, PHP extensions PDO (SQLite or MySQL), mbstring, fileinfo, openssl, tokenizer, XML, cURL. No Node build step is required.

Windows PowerShell:
```powershell
git clone https://github.com/absiddiq49/to-let-bd.git
cd to-let-bd
powershell -ExecutionPolicy Bypass -File .\setup.ps1
php artisan tolet:admin
php artisan serve
```

Linux/macOS:
```bash
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan tolet:admin
php artisan serve
```

Open http://127.0.0.1:8000 in Chrome. Admin login: http://127.0.0.1:8000/admin/login. Local OTPs are logged to storage/logs/laravel.log. Do not use APP_ENV=local on a live server. No default credentials or fake ads are seeded.

### Existing database
Back up the database and uploaded files. Copy the previous .env separately (never commit it); run composer install and php artisan migrate. Existing data is retained by the additive migration. The new UI replaces the former Filament-only admin. Existing admin accounts need an OTP-enabled phone assigned uniquely; use `php artisan tolet:admin` for a new account.

### MySQL
Set DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env before running migrations. Use an actual database created in MySQL.

### SMS gateway & deployment
The gateway adapter in app/Services/OtpService.php expects form fields api_key, number and message, and a successful HTTP response. Configure SMS_URL and SMS_API_KEY to your provider, verify its response semantics and adapt if needed. Use HTTPS, APP_ENV=production, APP_DEBUG=false, SESSION_SECURE_COOKIE=true, strong APP_KEY, private .env, a writable storage directory, production database/cache, backups and monitoring. Point the web root to public/; do not expose storage/logs or .env. Use a private staging environment and verify SMS, OTP delivery, access policies, image uploads and database recovery before public launch. Configure consent/privacy policies appropriate for the deployment.

### Tests
```bash
php artisan test
```
GitHub Actions installs PHP/Composer dependencies and runs the test suite on SQLite. Includes visibility/expiry, ownership, favorites, duplicate reports, admin moderation and OTP challenge tests. The included original archive is legacy and should not be used as the installation source.

### Design
No third-party image dependencies. Only uploaded authentic property photos are displayed, and placeholder imagery is clearly a placeholder. Approved listings become public; owner phone is revealed only to authenticated users. All data and administrative decisions are persisted in the server database, not localStorage.
