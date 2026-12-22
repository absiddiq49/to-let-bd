<?php
namespace App\Services;
use Illuminate\Support\Facades\{Cache,Hash,Http,Log,RateLimiter};
class OtpService {
    public function send(string $phone,string $purpose='user'):bool {
        if(!RateLimiter::attempt("otp-send:$phone",3,fn()=>true,600)) return false;
        $key="otp:$purpose:$phone"; $code=(string)random_int(100000,999999);
        Cache::put($key,Hash::make($code),now()->addMinutes(5));Cache::forget("$key:attempts");
        try{
            if(app()->isLocal())Log::info("Local OTP for $phone ($purpose): $code");
            else{
                $url=config('sms.url');$apiKey=config('sms.key');
                if(!$url||!$apiKey)throw new \RuntimeException('SMS not configured');
                Http::asForm()->timeout(10)->post($url,['api_key'=>$apiKey,'number'=>$phone,'message'=>"ToLet BD OTP: $code"])->throw();
            }
            return true;
        }catch(\Throwable $e){Cache::forget($key);Log::warning('OTP delivery failed');return false;}
    }
    public function verify(string $phone,string $code,string $purpose='user'):bool {
        $key="otp:$purpose:$phone";
        return Cache::lock("$key:lock",10)->get(function()use($key,$code){
            $hash=Cache::get($key);if(!$hash)return false;
            Cache::add("$key:attempts",0,300);
            if(Cache::increment("$key:attempts")>5||!Hash::check($code,$hash))return false;
            Cache::forget($key);Cache::forget("$key:attempts");return true;
        })??false;
    }
}
