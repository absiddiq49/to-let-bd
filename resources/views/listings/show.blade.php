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
                        <div class="spaced" style="display:grid; gap:8px;">
                            @if($listing->user->phone)
                                <a class="primary w-full" href="tel:{{ $listing->user->phone }}">📞 কল করুন · {{ $listing->user->phone }}</a>
                            @else
                                <p class="sub">ফোন নম্বর দেওয়া নেই।</p>
                            @endif

                            @if($listing->whatsapp_url)
                                <a class="whatsapp-btn" target="_blank" rel="noopener" href="{{ $listing->whatsapp_url }}">💬 WhatsApp-এ মেসেজ দিন</a>
                            @endif

                            @php($saved = auth()->user()->savedListings()->where('listings.id', $listing->id)->exists())
                            <form method="post" action="{{ route($saved ? 'listings.unfavorite' : 'listings.favorite', $listing) }}">
                                @csrf
                                @if($saved) @method('DELETE') @endif
                                <button class="quiet w-full">{{ $saved ? '♥ পছন্দ থেকে সরান' : '♡ পছন্দের তালিকায় রাখুন' }}</button>
                            </form>
                        </div>
                    @else
                        <a class="primary w-full spaced" href="{{ route('login') }}">ফোন ও WhatsApp দেখতে লগইন করুন</a>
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
