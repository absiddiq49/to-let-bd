@extends('layout')
@section('title', $listing->display_title.' — '.$listing->area.', '.$listing->district.' | টু-লেট খুঁজি')
@section('meta_description', $listing->display_title.'। মাসিক ভাড়া ৳'.number_format($listing->rent).'। এলাকা: '.$listing->area.', '.$listing->district.'। বিস্তারিত জানতে টু-লেট খুঁজি দেখুন।')
@section('og_type', 'article')
@if($listing->photo)
    @section('og_image', asset('storage/'.$listing->photo))
@endif

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "RealEstateListing",
    "name": @json($listing->display_title),
    "description": @json($listing->description ?: $listing->display_title),
    "url": @json(route('listings.show', $listing)),
    "offers": {
        "@type": "Offer",
        "price": {{ (int) $listing->rent }},
        "priceCurrency": "BDT"
    }
}
</script>
@endpush

@section('body')
<div class="wrap page">
    <div class="page-title">
        <a class="quiet small" href="{{ route('home') }}">← সব বিজ্ঞাপন</a>
        <div class="actions">
            @if($listing->is_verified)<span class="pill verified-pill">✓ যাচাইকৃত বিজ্ঞাপন</span>@endif
            @if($listing->is_featured)<span class="pill featured-pill">★ ফিচার্ড</span>@endif
            <span class="pill {{ $listing->display_status }}">{{ config('tolet.statuses')[$listing->display_status] }}</span>
        </div>
    </div>

    <div class="listing-detail">
        <section class="panel">
            <div class="photo">
                @if($listing->photo)
                    <img src="{{ asset('storage/'.$listing->photo) }}" alt="{{ $listing->display_title }}">
                @else
                    @include('listings.poster', ['item' => $listing])
                @endif
            </div>

            <h1>{{ $listing->display_title }}</h1>
            <div class="place">⌖ {{ $listing->area }}, {{ $listing->district }} · 👁 {{ number_format($listing->views_count ?? 0) }} বার দেখা হয়েছে</div>

            <div class="detail-row">
                <span>{{ $listing->type }}</span>
                <span>{{ config('tolet.owner_types')[$listing->owner_type ?? 'owner'] ?? 'মালিক নিজে' }}</span>
                @if($listing->tenant_preference && isset(config('tolet.tenant_preferences')[$listing->tenant_preference]))
                    <span>{{ config('tolet.tenant_preferences')[$listing->tenant_preference] }}</span>
                @endif
                @if($listing->bedrooms !== null)<span>{{ $listing->bedrooms }} বেডরুম</span>@endif
                @if($listing->bathrooms !== null)<span>{{ $listing->bathrooms }} বাথরুম</span>@endif
                @if($listing->size_sqft)<span>{{ number_format($listing->size_sqft) }} বর্গফুট</span>@endif
            </div>

            <div class="info-grid">
                <div class="info-cell"><small>কোন মাসের জন্য / খালি</small><b>{{ $listing->available_month_label }}@if($listing->available_from && !$listing->is_immediate) ({{ $listing->available_from->format('d-m-Y') }})@endif</b></div>
                <div class="info-cell"><small>তলা / ফ্লোর</small><b>{{ $listing->floor_level ?: 'উল্লেখ নেই' }}</b></div>
                <div class="info-cell"><small>গ্যাস সুবিধা</small><b>{{ $listing->gas_type ? (config('tolet.gas_types')[$listing->gas_type] ?? 'উল্লেখ নেই') : 'উল্লেখ নেই' }}</b></div>
                <div class="info-cell"><small>বিদ্যুৎ মিটার</small><b>{{ $listing->electricity_type ? (config('tolet.electricity_types')[$listing->electricity_type] ?? 'উল্লেখ নেই') : 'উল্লেখ নেই' }}</b></div>
            </div>

            @if(count($listing->amenities_list))
                <h2 class="spaced" style="font-size:19px;">সুবিধাসমূহ</h2>
                <div class="amenity-grid">
                    @foreach($listing->amenities_list as $label)
                        <div class="amenity-item">✓ {{ $label }}</div>
                    @endforeach
                </div>
            @endif

            <h2 class="spaced" style="font-size:19px;">সম্পত্তির বিবরণ</h2>
            <p class="summary">{{ $listing->description ?: 'বিস্তারিত জানতে মালিকের সাথে যোগাযোগ করুন।' }}</p>
            @if($listing->features)
                <p class="sub"><b>অতিরিক্ত সুবিধা:</b> {{ $listing->features }}</p>
            @endif
        </section>

        <aside>
            <div class="panel">
                <div class="price">৳{{ number_format($listing->rent) }} <span>/ মাস</span></div>

                <div class="cost-box">
                    <div class="cost-line"><span>মূল ভাড়া</span><span>৳{{ number_format($listing->rent) }}</span></div>
                    @if($listing->service_charge !== null)
                        <div class="cost-line"><span>সার্ভিস চার্জ</span><span>৳{{ number_format($listing->service_charge) }}</span></div>
                    @endif
                    @if($listing->water_bill !== null)
                        <div class="cost-line"><span>পানির বিল</span><span>৳{{ number_format($listing->water_bill) }}</span></div>
                    @endif
                    <div class="cost-line"><span>মোট আনুমানিক মাসিক খরচ</span><span>৳{{ number_format($listing->total_monthly_cost) }}</span></div>
                </div>

                @if($listing->advance_months)
                    <p class="sub"><b>অ্যাডভান্স / জামানত:</b> {{ $listing->advance_months }} মাস (৳{{ number_format($listing->advance_amount) }})</p>
                @endif

                @if($listing->isLive())
                    @auth
                        <div class="contact-card spaced">
                            <div class="contact-meta">
                                <span class="contact-avatar" aria-hidden="true">{{ mb_substr($listing->user->name ?: 'ম', 0, 1) }}</span>
                                <div>
                                    <b>{{ $listing->user->name ?: 'মালিক' }}</b>
                                    <small>{{ ($listing->owner_type ?? 'owner') === 'owner' ? 'সরাসরি বাড়ির মালিক' : 'ব্রোকার / এজেন্ট' }}@if($listing->user->phone) · {{ $listing->user->phone }}@endif</small>
                                </div>
                            </div>

                            <div class="contact-grid">
                                @if($listing->user->phone)
                                    <a class="contact-btn call" href="tel:{{ $listing->user->phone }}">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                        <span>কল করুন</span>
                                    </a>
                                @endif

                                @if($listing->whatsapp_url)
                                    <a class="contact-btn wa" target="_blank" rel="noopener" href="{{ $listing->whatsapp_url }}">
                                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.47 0 .11 5.36.11 11.95c0 2.11.55 4.17 1.6 5.99L0 24l6.24-1.64a11.93 11.93 0 0 0 5.82 1.49h.01c6.58 0 11.94-5.36 11.94-11.95 0-3.19-1.24-6.19-3.49-8.42zM12.07 21.84h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.21-3.7.97.99-3.61-.23-.37a9.9 9.9 0 0 1-1.52-5.29c0-5.47 4.45-9.92 9.92-9.92 2.65 0 5.14 1.03 7.01 2.91a9.85 9.85 0 0 1 2.9 7.02c0 5.47-4.45 9.92-9.95 9.92zm5.44-7.43c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                                        <span>WhatsApp</span>
                                    </a>
                                @endif
                            </div>

                            @if(!$listing->user->phone && !$listing->whatsapp_url)
                                <p class="sub">ফোন নম্বর দেওয়া নেই।</p>
                            @endif

                            @php($saved = auth()->user()->savedListings()->where('listings.id', $listing->id)->exists())
                            <form method="post" action="{{ route($saved ? 'listings.unfavorite' : 'listings.favorite', $listing) }}">
                                @csrf
                                @if($saved) @method('DELETE') @endif
                                <button class="save-btn {{ $saved ? 'is-saved' : '' }}" type="submit">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    <span>{{ $saved ? 'সংরক্ষিত (সরান)' : 'পছন্দের তালিকায় রাখুন' }}</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <a class="contact-btn call w-full spaced" href="{{ route('login') }}">
                            <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span>ফোন ও WhatsApp দেখতে লগইন করুন</span>
                        </a>
                    @endauth
                @endif

                <div class="note">
                    <b>নিরাপত্তা পরামর্শ</b>
                    <p>বাসা সরাসরি না দেখে কোনো অগ্রিম টাকা বা বুকিং ফি পাঠাবেন না। মালিকের পরিচয়পত্র যাচাই করুন।</p>
                </div>
            </div>

            @auth
                @if($listing->isLive() && auth()->id() !== $listing->user_id)
                    <form method="post" class="panel spaced" action="{{ route('visits.store', $listing) }}">
                        @csrf
                        <h3 style="margin:0 0 6px;">বাসা দেখার সময় বুক করুন</h3>
                        @if($myVisit)
                            <div class="note" style="margin:8px 0 12px;">
                                <b>আপনার সর্বশেষ অনুরোধ:</b> {{ $myVisit->preferred_date->format('d-m-Y') }} ·
                                <span class="pill {{ $myVisit->status }}">{{ config('tolet.visit_statuses')[$myVisit->status] ?? $myVisit->status }}</span>
                            </div>
                        @endif
                        <div class="field spaced">
                            <label for="preferred_date">তারিখ</label>
                            <input id="preferred_date" type="date" name="preferred_date" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field spaced">
                            <label for="preferred_time">পছন্দের সময়</label>
                            <select id="preferred_time" name="preferred_time" required>
                                @foreach(config('tolet.visit_times') as $k => $v)
                                    <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field spaced">
                            <label for="visit_message">সংক্ষিপ্ত বার্তা (ঐচ্ছিক)</label>
                            <textarea id="visit_message" name="message" maxlength="400" placeholder="যেমন: আমরা ২ জন ফ্যামিলি, দেখতে আসতে চাই।"></textarea>
                        </div>
                        <button class="primary w-full spaced" type="submit">ভিজিট অনুরোধ পাঠান</button>
                    </form>

                    <form method="post" class="panel spaced" action="{{ route('listings.report', $listing) }}">
                        @csrf
                        <h3 style="margin:0 0 8px;">বিজ্ঞাপন রিপোর্ট করুন</h3>
                        <div class="field">
                            <label for="reason">কারণ</label>
                            <select name="reason" id="reason" required>
                                @foreach(config('tolet.report_reasons') as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field spaced">
                            <label for="details">অতিরিক্ত তথ্য</label>
                            <textarea name="details" id="details" maxlength="500" placeholder="ভুল তথ্য বা প্রতারণার বিবরণ লিখুন"></textarea>
                        </div>
                        <button class="danger w-full spaced" type="submit">রিপোর্ট জমা দিন</button>
                    </form>
                @endif
            @endauth
        </aside>
    </div>

    @if(isset($similar) && $similar->count())
        <section class="section">
            <h2 style="margin-bottom:14px;">কাছাকাছি অন্যান্য বিজ্ঞাপন</h2>
            <div class="cards">
                @foreach($similar as $l)
                    @include('listings.card')
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
