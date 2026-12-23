<?php

namespace App\Http\Controllers;

use App\Models\{Listing, Report, ModerationLog, User, Visit, WantedPost};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate([
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected', 'rented', 'expired', 'reported', 'verified'])],
            'q' => 'nullable|string|max:100',
        ]);
        $status = $f['status'] ?? 'pending';
        $query = Listing::with('user')->withCount(['reports as open_reports_count' => fn ($q) => $q->whereNull('resolved_at')]);

        if ($status === 'reported') {
            $query->whereHas('reports', fn ($q) => $q->whereNull('resolved_at'));
        } elseif ($status === 'expired') {
            $query->where('status', 'approved')->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '<=', now()));
        } elseif ($status === 'approved') {
            $query->live();
        } elseif ($status === 'verified') {
            $query->where('is_verified', true);
        } else {
            $query->where('status', $status);
        }

        if (!empty($f['q'])) {
            $v = $f['q'];
            $query->where(fn ($q) => $q->where('title', 'like', "%$v%")->orWhere('area', 'like', "%$v%")->orWhere('district', 'like', "%$v%"));
        }

        $stats = [
            'pending' => Listing::where('status', 'pending')->count(),
            'approved' => Listing::live()->count(),
            'verified' => Listing::live()->where('is_verified', true)->count(),
            'featured' => Listing::live()->where('is_featured', true)->count(),
            'reported' => Listing::whereHas('reports', fn ($q) => $q->whereNull('resolved_at'))->count(),
            'users' => User::where('role', 'user')->count(),
            'visits' => Visit::where('status', 'pending')->count(),
            'wanted' => WantedPost::active()->count(),
        ];

        $listings = $query->latest()->paginate(20)->withQueryString();
        return view('admin.index', compact('listings', 'stats', 'status'));
    }

    public function review(Listing $listing)
    {
        $listing->load(['user', 'reports.user', 'visits.user']);
        return view('admin.review', compact('listing'));
    }

    public function moderate(Request $r, Listing $listing)
    {
        $v = $r->validate([
            'action' => ['required', Rule::in(['approve', 'reject'])],
            'note' => 'nullable|required_if:action,reject|string|max:500',
        ]);
        DB::transaction(function () use ($r, $listing, $v) {
            $l = Listing::lockForUpdate()->findOrFail($listing->id);
            $l->forceFill([
                'status' => $v['action'] === 'approve' ? 'approved' : 'rejected',
                'expires_at' => $v['action'] === 'approve' ? now()->addDays(30) : null,
                'moderation_note' => $v['note'] ?? null,
            ])->save();
            ModerationLog::create([
                'listing_id' => $l->id,
                'admin_id' => $r->user()->id,
                'action' => $v['action'],
                'note' => $v['note'] ?? null,
            ]);
        });
        return redirect()->route('admin.index')->with('ok', 'বিজ্ঞাপনের অবস্থা আপডেট হয়েছে।');
    }

    public function toggleVerify(Request $r, Listing $listing)
    {
        $listing->forceFill(['is_verified' => !$listing->is_verified])->save();
        ModerationLog::create([
            'listing_id' => $listing->id,
            'admin_id' => $r->user()->id,
            'action' => $listing->is_verified ? 'verify' : 'unverify',
            'note' => $listing->is_verified ? 'যাচাইকৃত ব্যাজ যুক্ত' : 'যাচাইকৃত ব্যাজ সরানো',
        ]);
        return back()->with('ok', $listing->is_verified ? 'বিজ্ঞাপনটি যাচাইকৃত হিসেবে চিহ্নিত হয়েছে।' : 'যাচাইকৃত ব্যাজ সরানো হয়েছে।');
    }

    public function toggleFeature(Request $r, Listing $listing)
    {
        $listing->forceFill(['is_featured' => !$listing->is_featured])->save();
        ModerationLog::create([
            'listing_id' => $listing->id,
            'admin_id' => $r->user()->id,
            'action' => $listing->is_featured ? 'feature' : 'unfeature',
            'note' => $listing->is_featured ? 'ফিচার্ড হিসেবে পিন করা হয়েছে' : 'ফিচার্ড থেকে সরানো হয়েছে',
        ]);
        return back()->with('ok', $listing->is_featured ? 'বিজ্ঞাপনটি ফিচার্ড করা হয়েছে।' : 'ফিচার্ড তালিকা থেকে সরানো হয়েছে।');
    }

    public function resolve(Request $r, Listing $listing, Report $report)
    {
        abort_unless($report->listing_id === $listing->id, 404);
        DB::transaction(function () use ($r, $listing, $report) {
            $locked = Report::lockForUpdate()->findOrFail($report->id);
            if ($locked->resolved_at) {
                return;
            }
            $locked->forceFill(['resolved_at' => now()])->save();
            ModerationLog::create([
                'listing_id' => $listing->id,
                'admin_id' => $r->user()->id,
                'action' => 'resolve-report',
                'note' => 'Report #'.$report->id,
            ]);
        });
        return back()->with('ok', 'রিপোর্ট নিষ্পত্তি হয়েছে।');
    }

    public function wanted()
    {
        $posts = WantedPost::with('user')->latest()->paginate(20);
        return view('admin.wanted', compact('posts'));
    }

    public function wantedStatus(Request $r, WantedPost $wantedPost)
    {
        $v = $r->validate(['status' => ['required', Rule::in(array_keys(config('tolet.wanted_statuses')))]]);
        $wantedPost->forceFill(['status' => $v['status']])->save();
        return back()->with('ok', 'বাসা চাই পোস্টের অবস্থা আপডেট হয়েছে।');
    }

    public function logs()
    {
        return view('admin.logs', ['logs' => ModerationLog::with(['listing', 'admin'])->latest()->paginate(30)]);
    }
}
