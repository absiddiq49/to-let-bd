<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate([
            'district' => ['nullable', Rule::in(config('tolet.districts'))],
            'type' => ['nullable', Rule::in(config('tolet.types'))],
            'tenant' => ['nullable', Rule::in(array_keys(config('tolet.tenant_preferences')))],
            'owner_only' => ['nullable', 'boolean'],
            'verified' => ['nullable', 'boolean'],
            'gas' => ['nullable', Rule::in(array_keys(config('tolet.gas_types')))],
            'month' => ['nullable', 'string', 'max:10'],
            'area' => 'nullable|string|max:100',
            'max' => 'nullable|integer|min:0|max:10000000',
            'sort' => ['nullable', Rule::in(['new', 'low', 'high', 'popular'])],
        ]);

        $q = Listing::live()->with('user')
            ->when($f['district'] ?? null, fn ($q, $v) => $q->where('district', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['tenant'] ?? null, fn ($q, $v) => $q->where(fn ($q) => $q->where('tenant_preference', $v)->orWhere('tenant_preference', 'anyone')))
            ->when(!empty($f['owner_only']), fn ($q) => $q->where('owner_type', 'owner'))
            ->when(!empty($f['verified']), fn ($q) => $q->where('is_verified', true))
            ->when($f['gas'] ?? null, fn ($q, $v) => $q->where('gas_type', $v))
            ->when($f['month'] ?? null, fn ($q, $v) => $q->forMonth($v))
            ->when($f['area'] ?? null, fn ($q, $v) => $q->where(fn ($q) => $q->where('area', 'like', "%$v%")->orWhere('title', 'like', "%$v%")->orWhere('district', 'like', "%$v%")))
            ->when(isset($f['max']), fn ($q) => $q->where('rent', '<=', $f['max']));

        $q->orderByDesc('is_featured');
        match ($f['sort'] ?? 'new') {
            'low' => $q->orderBy('rent'),
            'high' => $q->orderByDesc('rent'),
            'popular' => $q->orderByDesc('views_count')->latest(),
            default => $q->latest(),
        };

        $listings = $q->paginate(12)->withQueryString();
        $quickStats = [
            'live' => Listing::live()->count(),
            'direct_owner' => Listing::live()->where('owner_type', 'owner')->count(),
            'verified' => Listing::live()->where('is_verified', true)->count(),
            'immediate' => Listing::live()->forMonth('now')->count(),
        ];

        $bnMonths = [
            1 => 'জানুয়ারি', 2 => 'ফেব্রুয়ারি', 3 => 'মার্চ', 4 => 'এপ্রিল',
            5 => 'মে', 6 => 'জুন', 7 => 'জুলাই', 8 => 'আগস্ট',
            9 => 'সেপ্টেম্বর', 10 => 'অক্টোবর', 11 => 'নভেম্বর', 12 => 'ডিসেম্বর',
        ];
        $bnDigits = ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯'];
        $monthOptions = ['now' => 'এখনই খালি'];
        for ($i = 1; $i <= 4; $i++) {
            $dt = now()->startOfMonth()->addMonths($i);
            $monthOptions[$dt->format('Y-m')] = $bnMonths[(int) $dt->format('n')].' '.strtr($dt->format('Y'), $bnDigits);
        }

        return view('home', compact('listings', 'quickStats', 'monthOptions'));
    }

    public function show(Request $r, Listing $listing)
    {
        abort_unless($listing->isLive() || ($r->user() && ($r->user()->id === $listing->user_id || $r->user()->isAdmin())), 404);
        if ($listing->isLive() && (!$r->user() || $r->user()->id !== $listing->user_id)) {
            $listing->increment('views_count');
        }
        $listing->load('user');
        $similar = Listing::live()
            ->where('id', '!=', $listing->id)
            ->where(fn ($q) => $q->where('district', $listing->district)->orWhere('type', $listing->type))
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $myVisit = $r->user()
            ? $listing->visits()->where('user_id', $r->user()->id)->latest()->first()
            : null;

        return view('listings.show', compact('listing', 'similar', 'myVisit'));
    }

    public function mine(Request $r)
    {
        $status = $r->validate(['status' => ['nullable', Rule::in(['pending', 'approved', 'rejected', 'rented', 'expired'])]])['status'] ?? null;
        $q = $r->user()->listings()->withCount(['visits as pending_visits_count' => fn ($q) => $q->where('status', 'pending')])->latest();
        if ($status === 'expired') {
            $q->where('status', 'approved')->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '<=', now()));
        } elseif ($status === 'approved') {
            $q->live();
        } elseif ($status) {
            $q->where('status', $status);
        }

        $ownerStats = [
            'total' => $r->user()->listings()->count(),
            'live' => $r->user()->listings()->live()->count(),
            'views' => (int) $r->user()->listings()->sum('views_count'),
            'pending_visits' => \App\Models\Visit::whereHas('listing', fn ($q) => $q->where('user_id', $r->user()->id))->where('status', 'pending')->count(),
        ];

        return view('mine', [
            'listings' => $q->paginate(12)->withQueryString(),
            'ownerStats' => $ownerStats,
        ]);
    }

    public function create()
    {
        return view('post', ['listing' => new Listing(['owner_type' => 'owner'])]);
    }

    public function edit(Request $r, Listing $listing)
    {
        $this->own($r, $listing);
        return view('post', compact('listing'));
    }

    private function own(Request $r, Listing $listing): void
    {
        abort_unless($listing->user_id === $r->user()->id, 403);
    }

    private function data(Request $r): array
    {
        $data = $r->validate([
            'title' => 'required|string|max:120',
            'district' => ['required', Rule::in(config('tolet.districts'))],
            'type' => ['required', Rule::in(config('tolet.types'))],
            'area' => 'required|string|max:100',
            'rent' => 'required|integer|min:1|max:10000000',
            'service_charge' => 'nullable|integer|min:0|max:1000000',
            'water_bill' => 'nullable|integer|min:0|max:100000',
            'advance_months' => 'nullable|integer|min:0|max:24',
            'bedrooms' => 'nullable|integer|min:0|max:50',
            'bathrooms' => 'nullable|integer|min:0|max:50',
            'size_sqft' => 'nullable|integer|min:1|max:1000000',
            'floor_level' => 'nullable|string|max:30',
            'owner_type' => ['nullable', Rule::in(array_keys(config('tolet.owner_types')))],
            'tenant_preference' => ['nullable', Rule::in(array_keys(config('tolet.tenant_preferences')))],
            'gas_type' => ['nullable', Rule::in(array_keys(config('tolet.gas_types')))],
            'electricity_type' => ['nullable', Rule::in(array_keys(config('tolet.electricity_types')))],
            'whatsapp' => ['nullable', 'string', 'regex:/^01[3-9][0-9]{8}$/'],
            'amenities' => 'nullable|array',
            'amenities.*' => ['string', Rule::in(array_keys(config('tolet.amenities')))],
            'available_from' => 'nullable|date',
            'features' => 'nullable|string|max:250',
            'description' => 'nullable|string|max:3000',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data['owner_type'] = $data['owner_type'] ?? 'owner';
        $data['amenities'] = array_values($data['amenities'] ?? []);
        unset($data['photo']);
        return $data;
    }

    public function store(Request $r)
    {
        $listing = new Listing($this->data($r));
        $listing->user_id = $r->user()->id;
        $listing->photo = $r->file('photo')?->store('listings', 'public');
        try {
            $listing->saveOrFail();
        } catch (\Throwable $e) {
            if ($listing->photo) {
                Storage::disk('public')->delete($listing->photo);
            }
            throw $e;
        }
        return redirect()->route('mine')->with('ok', 'বিজ্ঞাপন জমা হয়েছে। অ্যাডমিন অনুমোদনের পর প্রকাশিত হবে।');
    }

    public function update(Request $r, Listing $listing)
    {
        $this->own($r, $listing);
        $data = $this->data($r);
        $old = $listing->photo;
        $new = $r->file('photo')?->store('listings', 'public');
        $listing->fill($data);
        if ($new) {
            $listing->photo = $new;
        }
        $listing->forceFill(['status' => 'pending', 'expires_at' => null, 'moderation_note' => null]);
        try {
            $listing->saveOrFail();
        } catch (\Throwable $e) {
            if ($new) {
                Storage::disk('public')->delete($new);
            }
            throw $e;
        }
        if ($new && $old) {
            Storage::disk('public')->delete($old);
        }
        return redirect()->route('mine')->with('ok', 'পরিবর্তন জমা হয়েছে। আবার পর্যালোচনা করা হবে।');
    }

    public function rented(Request $r, Listing $listing)
    {
        $this->own($r, $listing);
        $listing->forceFill(['status' => 'rented', 'expires_at' => null])->save();
        return back()->with('ok', 'ভাড়া হয়েছে হিসেবে চিহ্নিত করা হয়েছে।');
    }

    public function renew(Request $r, Listing $listing)
    {
        $this->own($r, $listing);
        abort_unless(in_array($listing->display_status, ['rented', 'expired', 'rejected'], true), 422);
        $listing->forceFill(['status' => 'pending', 'expires_at' => null, 'moderation_note' => null])->save();
        return back()->with('ok', 'পুনরায় পর্যালোচনার জন্য পাঠানো হয়েছে।');
    }

    public function report(Request $r, Listing $listing)
    {
        abort_unless($listing->isLive() && $listing->user_id !== $r->user()->id, 403);
        $v = $r->validate([
            'reason' => ['required', Rule::in(array_keys(config('tolet.report_reasons')))],
            'details' => 'nullable|string|max:500',
        ]);
        $listing->reports()->firstOrCreate(['user_id' => $r->user()->id], $v);
        return back()->with('ok', 'রিপোর্ট গ্রহণ করা হয়েছে।');
    }

    public function saved(Request $r)
    {
        return view('listings.saved', ['listings' => $r->user()->savedListings()->live()->latest('listings.created_at')->paginate(12)]);
    }

    public function favorite(Request $r, Listing $listing)
    {
        abort_unless($listing->isLive(), 404);
        $r->user()->savedListings()->syncWithoutDetaching([$listing->id]);
        return back()->with('ok', 'পছন্দের তালিকায় যোগ হয়েছে।');
    }

    public function unfavorite(Request $r, Listing $listing)
    {
        $r->user()->savedListings()->detach($listing->id);
        return back()->with('ok', 'পছন্দের তালিকা থেকে সরানো হয়েছে।');
    }

    public function destroy(Request $r, Listing $listing)
    {
        $this->own($r, $listing);
        $photo = $listing->photo;
        $listing->delete();
        if ($photo) {
            Storage::disk('public')->delete($photo);
        }
        return back()->with('ok', 'বিজ্ঞাপন মুছে ফেলা হয়েছে।');
    }

    public function sitemap()
    {
        $listings = Listing::live()->latest()->take(500)->get(['id', 'updated_at']);
        return response()->view('sitemap', compact('listings'))->header('Content-Type', 'application/xml');
    }
}
