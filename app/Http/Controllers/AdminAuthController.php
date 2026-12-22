<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Hash};
class AdminAuthController extends Controller {
    public function login(){return view('admin.login');}
    public function password(Request $r,OtpService $otp){
        $v=$r->validate(['email'=>'required|email|max:255','password'=>'required|string|max:4096']);
        $u=User::where('email',$v['email'])->first();
        if(!$u||!$u->isAdmin()||!$u->password||!Hash::check($v['password'],$u->password)||!$u->phone)
            return back()->withErrors(['email'=>'লগইন তথ্য সঠিক নয়।'])->withInput($r->only('email'));
        if(!$otp->send($u->phone,'admin'))return back()->withErrors(['email'=>'কোড পাঠানো যায়নি। পরে চেষ্টা করুন।']);
        $r->session()->regenerate();$r->session()->put('admin_challenge',['id'=>$u->id,'expires'=>now()->addMinutes(5)->timestamp]);
        return back()->with('ok','নিবন্ধিত মোবাইলে যাচাইকরণ কোড পাঠানো হয়েছে।');
    }
    public function verify(Request $r,OtpService $otp){
        $code=$r->validate(['code'=>'required|digits:6'])['code'];$c=$r->session()->get('admin_challenge');
        $u=$c&&$c['expires']>=now()->timestamp?User::find($c['id']):null;
        if(!$u||!$u->isAdmin()||!$u->phone||!$otp->verify($u->phone,$code,'admin'))return back()->withErrors(['code'=>'ভুল কোড অথবা মেয়াদ শেষ।']);
        $r->session()->forget('admin_challenge');Auth::login($u);$r->session()->regenerate();
        return redirect()->route('admin.index');
    }
}
