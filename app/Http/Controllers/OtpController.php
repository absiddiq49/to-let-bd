<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller {
    private array $phone = ['required', 'regex:/^01[3-9]\d{8}$/'];

    public function send(Request $r, OtpService $otp) {
        $phone = $r->validate(['phone' => $this->phone])['phone'];
        if (! $otp->send($phone)) return back()->withErrors(['phone' => 'অনেকবার চেষ্টা হয়েছে, ১০ মিনিট পর আবার করুন।']);
        $r->session()->put('otp_phone', $phone);
        return back()->with('ok', 'কোড পাঠানো হয়েছে।');
    }
    public function verify(Request $r, OtpService $otp) {
        $code = $r->validate(['code' => 'required|digits:6'])['code'];
        $phone = $r->session()->get('otp_phone');
        if (! $phone || ! $otp->verify($phone, $code)) return back()->withErrors(['code' => 'কোড ভুল বা মেয়াদ শেষ।']);
        $user = User::firstOrCreate(['phone' => $phone], ['name' => $phone]);
        // admin কখনো OTP দিয়ে ঢুকবে না, /admin থেকে password দিয়ে ঢুকবে
        if ($user->role === 'admin') return back()->withErrors(['code' => 'অ্যাডমিন /admin থেকে লগইন করুন।']);
        Auth::login($user);
        $r->session()->regenerate();
        $r->session()->forget('otp_phone');
        return redirect()->intended('/')->with('ok', 'লগইন হয়েছে।');
    }
}
