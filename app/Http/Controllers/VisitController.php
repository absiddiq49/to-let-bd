<?php

namespace App\Http\Controllers;

use App\Models\{Listing, Visit};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisitController extends Controller
{
    public function index(Request $r)
    {
        $incoming = Visit::with(['listing', 'user'])
            ->whereHas('listing', fn ($q) => $q->where('user_id', $r->user()->id))
            ->latest()
            ->paginate(15, ['*'], 'in');

        $sent = $r->user()->visits()
            ->with(['listing.user'])
            ->latest()
            ->paginate(15, ['*'], 'out');

        return view('visits.index', compact('incoming', 'sent'));
    }

    public function store(Request $r, Listing $listing)
    {
        abort_unless($listing->isLive() && $listing->user_id !== $r->user()->id, 403);
        $v = $r->validate([
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => ['required', Rule::in(array_keys(config('tolet.visit_times')))],
            'message' => 'nullable|string|max:400',
        ]);

        Visit::create([
            'listing_id' => $listing->id,
            'user_id' => $r->user()->id,
            'preferred_date' => $v['preferred_date'],
            'preferred_time' => $v['preferred_time'],
            'message' => $v['message'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('ok', 'বাসা দেখার অনুরোধ পাঠানো হয়েছে। মালিক নিশ্চিত করলে এখানে দেখতে পাবেন।');
    }

    public function respond(Request $r, Visit $visit)
    {
        abort_unless($visit->listing->user_id === $r->user()->id, 403);
        $v = $r->validate([
            'status' => ['required', Rule::in(['accepted', 'declined'])],
            'owner_note' => 'nullable|string|max:300',
        ]);
        $visit->forceFill([
            'status' => $v['status'],
            'owner_note' => $v['owner_note'] ?? null,
        ])->save();

        return back()->with('ok', $v['status'] === 'accepted' ? 'ভিজিট অনুরোধ নিশ্চিত করা হয়েছে।' : 'ভিজিট অনুরোধ বাতিল করা হয়েছে।');
    }
}
