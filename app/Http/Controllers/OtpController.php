<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class OtpController extends Controller {
    public function send(Request $r, OtpService $otp) {
        $phone=$r->validate(['phone'=>['required','regex:/^01[3-9]\d{8}$/']])['phone'];
        if(!$otp->send($phone))return back()->withErrors(['phone'=>'কোড পাঠানো যায়নি। কিছুক্ষণ পর আবার চেষ্টা করুন।'])->withInput();
        $r->session()->put('otp_phone',$phone);
        return back()->with('ok','কোড পাঠানো হয়েছে।');
    }
    public function verify(Request $r, OtpService $otp) {
        $code=$r->validate(['code'=>'required|digits:6'])['code'];$phone=$r->session()->get('otp_phone');
        if(!$phone||!$otp->verify($phone,$code))return back()->withErrors(['code'=>'কোড ভুল অথবা মেয়াদ শেষ।']);
        $r->session()->forget('otp_phone');$user=User::firstOrCreate(['phone'=>$phone],['name'=>$phone]);
        if($user->isAdmin())return redirect()->route('admin.login')->withErrors(['code'=>'অ্যাডমিন লগইন ব্যবহার করুন।']);
        Auth::login($user);$r->session()->regenerate();
        return redirect()->intended(route('home'))->with('ok','লগইন সম্পন্ন হয়েছে।');
    }
}
