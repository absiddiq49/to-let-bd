<?php
namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ListingController extends Controller {
    public function index(Request $r) {
        $f = $r->validate(['district' => 'nullable|string', 'type' => 'nullable|string', 'area' => 'nullable|string|max:100', 'max' => 'nullable|integer']);
        $listings = Listing::live()->with('user')
            ->when($f['district'] ?? null, fn ($q, $v) => $q->where('district', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['area'] ?? null, fn ($q, $v) => $q->where('area', 'like', "%$v%"))
            ->when($f['max'] ?? null, fn ($q, $v) => $q->where('rent', '<=', $v))
            ->latest()->simplePaginate(12)->withQueryString();
        return view('home', compact('listings'));
    }
    public function mine(Request $r) {
        return view('mine', ['listings' => Listing::where('user_id', $r->user()->id)->latest()->get()]);
    }
    public function store(Request $r) {
        $data = $r->validate([
            'district' => ['required', Rule::in(config('tolet.districts'))],
            'type' => ['required', Rule::in(config('tolet.types'))],
            'area' => 'required|string|max:100', 'rent' => 'required|integer|min:1|max:10000000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $l = new Listing($data);
        $l->user_id = $r->user()->id;
        $l->photo = $r->file('photo')?->store('listings', 'public');
        $l->save();
        return redirect('/mine')->with('ok', 'জমা হয়েছে। অনুমোদনের পর দেখা যাবে।');
    }
    public function report(Request $r, Listing $listing) {
        $listing->reports()->firstOrCreate(['user_id' => $r->user()->id]);
        return back()->with('ok', 'রিপোর্ট পাওয়া গেছে।');
    }
    public function destroy(Request $r, Listing $listing) {
        abort_unless($listing->user_id === $r->user()->id, 403);
        if ($listing->photo) Storage::disk('public')->delete($listing->photo);
        $listing->delete();
        return back()->with('ok', 'মুছে ফেলা হয়েছে।');
    }
}
