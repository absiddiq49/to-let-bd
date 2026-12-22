<?php
namespace App\Http\Controllers;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class ListingController extends Controller {
    public function index(Request $r) {
        $f=$r->validate([
            'district'=>['nullable',Rule::in(config('tolet.districts'))],
            'type'=>['nullable',Rule::in(config('tolet.types'))],
            'area'=>'nullable|string|max:100','max'=>'nullable|integer|min:0|max:10000000',
            'sort'=>['nullable',Rule::in(['new','low','high'])],
        ]);
        $q=Listing::live()->with('user')
            ->when($f['district']??null,fn($q,$v)=>$q->where('district',$v))
            ->when($f['type']??null,fn($q,$v)=>$q->where('type',$v))
            ->when($f['area']??null,fn($q,$v)=>$q->where(fn($q)=>$q->where('area','like',"%$v%")->orWhere('title','like',"%$v%")))
            ->when(isset($f['max']),fn($q)=>$q->where('rent','<=',$f['max']));
        match($f['sort']??'new') {'low'=>$q->orderBy('rent'),'high'=>$q->orderByDesc('rent'),default=>$q->latest()};
        $listings=$q->paginate(12)->withQueryString();
        return view('home',compact('listings'));
    }
    public function show(Request $r,Listing $listing) {
        abort_unless($listing->isLive() || ($r->user() && ($r->user()->id===$listing->user_id || $r->user()->isAdmin())),404);
        $listing->load('user');
        return view('listings.show',compact('listing'));
    }
    public function mine(Request $r) {
        $status=$r->validate(['status'=>['nullable',Rule::in(['pending','approved','rejected','rented','expired'])]] )['status']??null;
        $q=$r->user()->listings()->latest();
        if($status==='expired') $q->where('status','approved')->where(fn($q)=>$q->whereNull('expires_at')->orWhere('expires_at','<=',now()));
        elseif($status==='approved') $q->live();
        elseif($status) $q->where('status',$status);
        return view('mine',['listings'=>$q->paginate(12)->withQueryString()]);
    }
    public function create(){return view('post',['listing'=>new Listing]);}
    public function edit(Request $r,Listing $listing){$this->own($r,$listing);return view('post',compact('listing'));}
    private function own(Request $r,Listing $listing):void {abort_unless($listing->user_id===$r->user()->id,403);}
    private function data(Request $r):array {
        $data=$r->validate([
            'title'=>'required|string|max:120',
            'district'=>['required',Rule::in(config('tolet.districts'))],
            'type'=>['required',Rule::in(config('tolet.types'))],
            'area'=>'required|string|max:100','rent'=>'required|integer|min:1|max:10000000',
            'service_charge'=>'nullable|integer|min:0|max:1000000',
            'bedrooms'=>'nullable|integer|min:0|max:50','bathrooms'=>'nullable|integer|min:0|max:50',
            'size_sqft'=>'nullable|integer|min:1|max:1000000','available_from'=>'nullable|date',
            'features'=>'nullable|string|max:250','description'=>'nullable|string|max:3000',
            'photo'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['photo']);
        return $data;
    }
    public function store(Request $r) {
        $listing=new Listing($this->data($r));
        $listing->user_id=$r->user()->id;
        $listing->photo=$r->file('photo')?->store('listings','public');
        try{$listing->saveOrFail();}catch(\Throwable $e){if($listing->photo)Storage::disk('public')->delete($listing->photo);throw $e;}
        return redirect()->route('mine')->with('ok','বিজ্ঞাপন জমা হয়েছে। অনুমোদনের পর প্রকাশিত হবে।');
    }
    public function update(Request $r,Listing $listing){
        $this->own($r,$listing); $data=$this->data($r); $old=$listing->photo;
        $new=$r->file('photo')?->store('listings','public');
        $listing->fill($data); if($new)$listing->photo=$new;
        $listing->forceFill(['status'=>'pending','expires_at'=>null,'moderation_note'=>null]);
        try{$listing->saveOrFail();}catch(\Throwable $e){if($new)Storage::disk('public')->delete($new);throw $e;}
        if($new&&$old)Storage::disk('public')->delete($old);
        return redirect()->route('mine')->with('ok','পরিবর্তন জমা হয়েছে। আবার পর্যালোচনা করা হবে।');
    }
    public function rented(Request $r,Listing $listing){
        $this->own($r,$listing);$listing->forceFill(['status'=>'rented','expires_at'=>null])->save();
        return back()->with('ok','ভাড়া হয়েছে হিসেবে চিহ্নিত করা হয়েছে।');
    }
    public function renew(Request $r,Listing $listing){
        $this->own($r,$listing);abort_unless(in_array($listing->display_status,['rented','expired','rejected'],true),422);
        $listing->forceFill(['status'=>'pending','expires_at'=>null,'moderation_note'=>null])->save();
        return back()->with('ok','পুনরায় পর্যালোচনার জন্য পাঠানো হয়েছে।');
    }
    public function report(Request $r,Listing $listing){
        abort_unless($listing->isLive() && $listing->user_id!==$r->user()->id,403);
        $v=$r->validate(['reason'=>['required',Rule::in(array_keys(config('tolet.report_reasons')))],'details'=>'nullable|string|max:500']);
        $listing->reports()->firstOrCreate(['user_id'=>$r->user()->id],$v);
        return back()->with('ok','রিপোর্ট গ্রহণ করা হয়েছে।');
    }
    public function saved(Request $r){
        return view('listings.saved',['listings'=>$r->user()->savedListings()->live()->latest('listings.created_at')->paginate(12)]);
    }
    public function favorite(Request $r,Listing $listing){
        abort_unless($listing->isLive(),404);
        $r->user()->savedListings()->syncWithoutDetaching([$listing->id]);
        return back()->with('ok','পছন্দের তালিকায় যোগ হয়েছে।');
    }
    public function unfavorite(Request $r,Listing $listing){
        $r->user()->savedListings()->detach($listing->id);
        return back()->with('ok','পছন্দের তালিকা থেকে সরানো হয়েছে।');
    }
    public function destroy(Request $r,Listing $listing){
        $this->own($r,$listing);$photo=$listing->photo;$listing->delete();
        if($photo)Storage::disk('public')->delete($photo);
        return back()->with('ok','বিজ্ঞাপন মুছে ফেলা হয়েছে।');
    }
}
