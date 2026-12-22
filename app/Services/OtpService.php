<?php
namespace App\Services;

use Illuminate\Support\Facades\{Cache, Hash, Http, Log, RateLimiter};

class OtpService {
    public function send(string $phone): bool {
        if (! RateLimiter::attempt("otp:$phone", 3, fn () => true, 600)) return false;
        $code = (string) random_int(100000, 999999);
        Cache::put("otp:$phone", Hash::make($code), now()->addMinutes(5));
        Cache::forget("otp-try:$phone");
        if (app()->isLocal()) {
            Log::info("OTP $phone: $code");
        } else {
            // parameter-এর নাম আপনার SMS provider-এর documentation অনুযায়ী বদলাবেন
            if (! config('sms.url')) throw new \RuntimeException('SMS_URL set করা হয়নি');
            Http::asForm()->timeout(10)->post(config('sms.url'), ['api_key' => config('sms.key'), 'number' => $phone, 'message' => "Your OTP is $code"])->throw();
        }
        return true;
    }
    public function verify(string $phone, string $code): bool {
        $hash = Cache::get("otp:$phone");
        if (! $hash) return false;
        Cache::add("otp-try:$phone", 0, 300);
        if (Cache::increment("otp-try:$phone") > 5 || ! Hash::check($code, $hash)) return false;
        Cache::forget("otp:$phone");
        return true;
    }
}
