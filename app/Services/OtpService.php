<?php
namespace App\Services;

use Illuminate\Support\Facades\{Cache, Hash, Log, RateLimiter};

class OtpService {
    public function send(string $phone): bool {
        if (! RateLimiter::attempt("otp:$phone", 3, fn () => true, 600)) return false;
        $code = (string) random_int(100000, 999999);
        Cache::put("otp:$phone", Hash::make($code), now()->addMinutes(5));
        Cache::forget("otp-try:$phone");
        // live করার আগে এখানে SMS gateway বসাতে হবে
        if (! app()->isLocal()) throw new \RuntimeException('SMS gateway set up করা হয়নি');
        Log::info("OTP $phone: $code");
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
