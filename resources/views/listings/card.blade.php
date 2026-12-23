<article class="card {{ $l->is_featured ? 'featured' : '' }}">
    <div class="photo">
        @if($l->photo)
            <img loading="lazy" src="{{ asset('storage/'.$l->photo) }}" alt="{{ $l->display_title }}">
        @else
            <span class="placeholder" aria-label="ছবি নেই">⌂</span>
        @endif

        <div class="badge-stack">
            <span class="tag">{{ $l->type }}</span>
            @if($l->is_featured)
                <span class="tag featured">★ ফিচার্ড</span>
            @endif
            @if($l->is_verified)
                <span class="tag verified">✓ যাচাইকৃত</span>
            @endif
            @if(($l->owner_type ?? 'owner') === 'owner')
                <span class="tag direct">মালিক নিজে</span>
            @endif
        </div>

        @auth
            @if($l->isLive())
                @php($isSaved = in_array($l->id, $savedIds ?? [], true))
                <form method="post" action="{{ route($isSaved ? 'listings.unfavorite' : 'listings.favorite', $l) }}">
                    @csrf
                    @if($isSaved) @method('DELETE') @endif
                    <button type="submit" aria-label="{{ $isSaved ? 'পছন্দ থেকে সরান' : 'পছন্দে রাখুন' }}" class="heart {{ $isSaved ? 'filled' : '' }}">{{ $isSaved ? '♥' : '♡' }}</button>
                </form>
            @endif
        @endauth
    </div>

    <div class="card-body">
        <div class="price-row">
            <div class="price">৳{{ number_format($l->rent) }} <span>/ মাস</span></div>
            @if($l->service_charge || $l->water_bill)
                <span class="total-hint">মোট ≈ ৳{{ number_format($l->total_monthly_cost) }}</span>
            @endif
        </div>
        <h3><a href="{{ route('listings.show', $l) }}">{{ $l->display_title }}</a></h3>
        <div class="place">⌖ {{ $l->area }}, {{ $l->district }}</div>

        <div class="details">
            @if($l->tenant_preference && isset(config('tolet.tenant_preferences')[$l->tenant_preference]))
                <span class="tenant-tag">{{ config('tolet.tenant_preferences')[$l->tenant_preference] }}</span>
            @endif
            @if($l->bedrooms !== null)<span>{{ $l->bedrooms }} বেড</span>@endif
            @if($l->bathrooms !== null)<span>{{ $l->bathrooms }} বাথ</span>@endif
            @if($l->size_sqft)<span>{{ number_format($l->size_sqft) }} বর্গফুট</span>@endif
            @if($l->gas_type && isset(config('tolet.gas_types')[$l->gas_type]))
                <span>{{ config('tolet.gas_types')[$l->gas_type] }}</span>
            @endif
        </div>
    </div>

    <div class="card-foot">
        @if($l->status === 'rented')
            <span class="pill rented">✕ ভাড়া হয়ে গেছে</span>
        @elseif($l->is_immediate)
            <span class="pill approved">✓ এখনই খালি</span>
        @else
            <span class="pill pending">📅 খালি: {{ $l->available_month_label }}</span>
        @endif
        <a class="quiet small" href="{{ route('listings.show', $l) }}">বিস্তারিত →</a>
    </div>

    @if($ownerView ?? false)
        <div class="card-foot" style="display:block; background:#fafcfb;">
            <div class="actions" style="justify-content:space-between;">
                <span class="pill {{ $l->display_status }}">{{ config('tolet.statuses')[$l->display_status] ?? $l->display_status }}</span>
                <span class="sub">👁 {{ number_format($l->views_count ?? 0) }} বার দেখা হয়েছে</span>
            </div>
            @if(($l->pending_visits_count ?? 0) > 0)
                <p class="sub" style="margin-top:6px;"><a class="text-link" href="{{ route('visits.index') }}">{{ $l->pending_visits_count }}টি নতুন ভিজিট অনুরোধ →</a></p>
            @endif
            @if($l->moderation_note)
                <p class="sub" style="color:var(--red);">মন্তব্য: {{ $l->moderation_note }}</p>
            @endif
            <div class="owner-actions">
                <a class="quiet small" href="{{ route('listings.edit', $l) }}">সম্পাদনা</a>
                @if(in_array($l->display_status, ['rented', 'expired', 'rejected']))
                    <form method="post" action="{{ route('listings.renew', $l) }}">@csrf<button class="primary small">পুনঃপ্রকাশ</button></form>
                @elseif($l->status !== 'rented')
                    <form method="post" action="{{ route('listings.rented', $l) }}">@csrf<button class="quiet small">ভাড়া হয়েছে</button></form>
                @endif
                <form method="post" data-confirm="বিজ্ঞাপনটি মুছে ফেলবেন?" action="{{ route('listings.destroy', $l) }}">@csrf @method('DELETE')<button class="danger small">মুছুন</button></form>
            </div>
        </div>
    @endif
</article>
