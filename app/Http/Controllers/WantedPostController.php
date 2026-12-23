<?php

namespace App\Http\Controllers;

use App\Models\WantedPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WantedPostController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate([
            'district' => ['nullable', Rule::in(config('tolet.districts'))],
            'type' => ['nullable', Rule::in(config('tolet.types'))],
            'tenant' => ['nullable', Rule::in(array_keys(config('tolet.tenant_preferences')))],
        ]);

        $posts = WantedPost::active()->with('user')
            ->when($f['district'] ?? null, fn ($q, $v) => $q->where('district', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['tenant'] ?? null, fn ($q, $v) => $q->where('tenant_preference', $v))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('wanted.index', compact('posts'));
    }

    public function store(Request $r)
    {
        $v = $r->validate([
            'title' => 'required|string|max:120',
            'district' => ['required', Rule::in(config('tolet.districts'))],
            'area' => 'required|string|max:100',
            'type' => ['required', Rule::in(config('tolet.types'))],
            'tenant_preference' => ['nullable', Rule::in(array_keys(config('tolet.tenant_preferences')))],
            'max_budget' => 'required|integer|min:500|max:10000000',
            'bedrooms' => 'nullable|integer|min:0|max:20',
            'move_in_date' => 'nullable|date',
            'details' => 'nullable|string|max:1000',
        ]);

        $v['user_id'] = $r->user()->id;
        WantedPost::create($v);

        return redirect()->route('wanted.index')->with('ok', 'আপনার "বাসা চাই" অনুরোধটি প্রকাশিত হয়েছে।');
    }

    public function close(Request $r, WantedPost $wantedPost)
    {
        abort_unless($wantedPost->user_id === $r->user()->id, 403);
        $wantedPost->forceFill(['status' => 'closed'])->save();
        return back()->with('ok', 'পোস্টটি "পাওয়া গেছে" হিসেবে বন্ধ করা হয়েছে।');
    }

    public function destroy(Request $r, WantedPost $wantedPost)
    {
        abort_unless($wantedPost->user_id === $r->user()->id, 403);
        $wantedPost->delete();
        return back()->with('ok', 'পোস্টটি মুছে ফেলা হয়েছে।');
    }
}
