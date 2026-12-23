@extends('layout')
@section('title', 'বিজ্ঞাপন পর্যালোচনা | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>বিজ্ঞাপন পর্যালোচনা #{{ $listing->id }}</h1>
            <p class="sub">{{ $listing->area }}, {{ $listing->district }} · {{ $listing->type }}</p>
        </div>
        <a class="quiet small" href="{{ route('admin.index') }}">← ড্যাশবোর্ড</a>
    </div>

    <div class="admin-review">
        <section class="panel">
            <div class="photo">
                @if($listing->photo)
                    <img src="{{ asset('storage/'.$listing->photo) }}" alt="সম্পত্তির ছবি">
                @else
                    <span class="placeholder">⌂</span>
                @endif
            </div>

            <div class="actions spaced">
                <span class="pill {{ $listing->display_status }}">{{ config('tolet.statuses')[$listing->display_status] }}</span>
                <span class="pill {{ ($listing->owner_type ?? 'owner') === 'owner' ? 'approved' : 'pending' }}">
                    {{ config('tolet.owner_types')[$listing->owner_type ?? 'owner'] ?? 'মালিক নিজে' }}
                </span>
                @if($listing->is_verified)<span class="pill verified-pill">✓ যাচাইকৃত</span>@endif
                @if($listing->is_featured)<span class="pill featured-pill">★ ফিচার্ড</span>@endif
            </div>

            <h2 class="spaced">{{ $listing->display_title }}</h2>
            <div class="price">৳{{ number_format($listing->rent) }} <span>/ মাস</span></div>
            <div class="info-grid">
                <div class="info-cell"><small>সার্ভিস চার্জ</small><b>{{ $listing->service_charge !== null ? '৳'.number_format($listing->service_charge) : 'উল্লেখ নেই' }}</b></div>
                <div class="info-cell"><small>পানির বিল</small><b>{{ $listing->water_bill !== null ? '৳'.number_format($listing->water_bill) : 'উল্লেখ নেই' }}</b></div>
                <div class="info-cell"><small>অ্যাডভান্স</small><b>{{ $listing->advance_months ? $listing->advance_months.' মাস' : 'উল্লেখ নেই' }}</b></div>
                <div class="info-cell"><small>ভাড়াটিয়ার ধরন</small><b>{{ $listing->tenant_preference ? (config('tolet.tenant_preferences')[$listing->tenant_preference] ?? '—') : 'উল্লেখ নেই' }}</b></div>
            </div>

            @if(count($listing->amenities_list))
                <p class="sub"><b>সুবিধাসমূহ:</b> {{ implode(', ', $listing->amenities_list) }}</p>
            @endif
            <p class="summary">{{ $listing->description }}</p>
            @if($listing->features)<p class="sub">{{ $listing->features }}</p>@endif

            <div class="note">
                <b>বিজ্ঞাপনদাতার তথ্য</b>
                <p>{{ $listing->user->name }} · {{ $listing->user->phone }}</p>
                @if($listing->whatsapp)<p>WhatsApp: {{ $listing->whatsapp }}</p>@endif
                @if($listing->expires_at)<p>মেয়াদ শেষ: {{ $listing->expires_at->format('d-m-Y') }}</p>@endif
            </div>
            @if($listing->moderation_note)
                <p class="sub spaced"><b>সর্বশেষ মন্তব্য:</b> {{ $listing->moderation_note }}</p>
            @endif
        </section>

        <div>
            <form class="panel" method="post" action="{{ route('admin.moderate', $listing) }}">
                @csrf
                <h2 style="margin:0 0 6px;">মডারেশন সিদ্ধান্ত</h2>
                <p class="sub">অনুমোদন করলে ৩০ দিনের জন্য প্রকাশিত হবে। বাতিল করলে কারণ লিখতে হবে।</p>
                <div class="field spaced">
                    <label for="note">পর্যালোচনা মন্তব্য</label>
                    <textarea id="note" name="note" maxlength="500" placeholder="বাতিল করলে অবশ্যই কারণ লিখুন...">{{ old('note') }}</textarea>
                </div>
                <div class="actions spaced">
                    <button class="primary" name="action" value="approve" type="submit">✓ অনুমোদন করুন</button>
                    <button class="danger" name="action" value="reject" type="submit">✕ বাতিল করুন</button>
                </div>
            </form>

            <div class="panel spaced">
                <h3 style="margin:0 0 10px;">বিশ্বাসযোগ্যতা ও প্রমোশন ব্যাজ</h3>
                <div class="actions">
                    <form method="post" action="{{ route('admin.toggle-verify', $listing) }}">
                        @csrf
                        <button class="{{ $listing->is_verified ? 'danger' : 'primary' }} small" type="submit">
                            {{ $listing->is_verified ? 'যাচাইকৃত ব্যাজ সরান' : '✓ যাচাইকৃত ব্যাজ দিন' }}
                        </button>
                    </form>
                    <form method="post" action="{{ route('admin.toggle-feature', $listing) }}">
                        @csrf
                        <button class="quiet small" type="submit">
                            {{ $listing->is_featured ? 'ফিচার্ড থেকে সরান' : '★ ফিচার্ড হিসেবে পিন করুন' }}
                        </button>
                    </form>
                </div>
            </div>

            <section class="panel spaced">
                <h2 style="margin:0 0 8px;">ব্যবহারকারীর রিপোর্ট ({{ $listing->reports->count() }})</h2>
                @forelse($listing->reports as $r)
                    <div class="report-item">
                        <b>{{ config('tolet.report_reasons')[$r->reason] ?? $r->reason }}</b>
                        <p class="summary">{{ $r->details }}</p>
                        <p class="sub">{{ $r->created_at->format('d-m-Y H:i') }} · রিপোর্টকারী: {{ $r->user?->phone ?? '—' }}</p>
                        @if($r->resolved_at)
                            <span class="pill approved">নিষ্পত্তি</span>
                        @else
                            <form method="post" action="{{ route('admin.resolve', [$listing, $r]) }}">
                                @csrf
                                <button class="quiet small" type="submit">নিষ্পত্তি করুন</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="sub">কোনো রিপোর্ট নেই।</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection
