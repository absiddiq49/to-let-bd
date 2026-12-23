@extends('layout')
@section('title', $listing->exists ? 'বিজ্ঞাপন সম্পাদনা | বাসাভাড়া বিডি' : 'নতুন ফ্রি বিজ্ঞাপন দিন | বাসাভাড়া বিডি')
@section('body')
<div class="wrap page">
    <div class="page-title">
        <div>
            <h1>{{ $listing->exists ? 'বিজ্ঞাপন সম্পাদনা' : 'নতুন ফ্রি বিজ্ঞাপন দিন' }}</h1>
            <p class="sub">সঠিক ও সম্পূর্ণ তথ্য দিলে দ্রুত এবং ভালো ভাড়াটিয়া পাওয়া যায়।</p>
        </div>
        <a class="quiet small" href="{{ route('mine') }}">আমার বিজ্ঞাপন</a>
    </div>

    <div class="form-layout">
        <form method="post" action="{{ $listing->exists ? route('listings.update', $listing) : route('listings.store') }}" enctype="multipart/form-data" class="panel form-grid">
            @csrf
            @if($listing->exists) @method('PUT') @endif

            <h3 class="form-section-title">১. মূল তথ্য</h3>
            <div class="field wide">
                <label for="title">বিজ্ঞাপনের শিরোনাম *</label>
                <input id="title" name="title" value="{{ old('title', $listing->title) }}" required maxlength="120" placeholder="যেমন: মিরপুর ১০-এ ৩ বেডের ফ্যামিলি বাসা (লিফট ও গ্যাসসহ)">
            </div>
            <div class="field">
                <label for="district">জেলা *</label>
                <select id="district" name="district" required>
                    <option value="">জেলা বাছুন</option>
                    @foreach(config('tolet.districts') as $d)
                        <option value="{{ $d }}" @selected(old('district', $listing->district) === $d)>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="area">এলাকা / রোড / ব্লক *</label>
                <input id="area" name="area" value="{{ old('area', $listing->area) }}" required maxlength="100" placeholder="যেমন: মিরপুর ১০, রোড ৪">
            </div>
            <div class="field">
                <label for="type">ভাড়ার ধরন *</label>
                <select id="type" name="type" required>
                    <option value="">ধরন বাছুন</option>
                    @foreach(config('tolet.types') as $t)
                        <option value="{{ $t }}" @selected(old('type', $listing->type) === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="tenant_preference">কার জন্য ভাড়া (ভাড়াটিয়ার ধরন)</label>
                <select id="tenant_preference" name="tenant_preference">
                    <option value="">উল্লেখ করুন</option>
                    @foreach(config('tolet.tenant_preferences') as $k => $label)
                        <option value="{{ $k }}" @selected(old('tenant_preference', $listing->tenant_preference) === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="owner_type">বিজ্ঞাপনদাতার পরিচয়</label>
                <select id="owner_type" name="owner_type">
                    @foreach(config('tolet.owner_types') as $k => $label)
                        <option value="{{ $k }}" @selected(old('owner_type', $listing->owner_type ?? 'owner') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="whatsapp">WhatsApp নম্বর (ঐচ্ছিক)</label>
                <input id="whatsapp" name="whatsapp" inputmode="numeric" maxlength="11" value="{{ old('whatsapp', $listing->whatsapp) }}" placeholder="01XXXXXXXXX">
            </div>

            <h3 class="form-section-title">২. ভাড়া ও খরচের স্বচ্ছ হিসাব</h3>
            <div class="field">
                <label for="rent">মূল মাসিক ভাড়া (৳) *</label>
                <input id="rent" name="rent" type="number" min="1" max="10000000" value="{{ old('rent', $listing->rent) }}" required>
            </div>
            <div class="field">
                <label for="service_charge">সার্ভিস চার্জ (৳)</label>
                <input id="service_charge" name="service_charge" type="number" min="0" max="1000000" value="{{ old('service_charge', $listing->service_charge) }}" placeholder="যেমন: ২০০০">
            </div>
            <div class="field">
                <label for="water_bill">পানির বিল (৳)</label>
                <input id="water_bill" name="water_bill" type="number" min="0" max="100000" value="{{ old('water_bill', $listing->water_bill) }}" placeholder="যেমন: ৫০০">
            </div>
            <div class="field">
                <label for="advance_months">অ্যাডভান্স (কত মাসের ভাড়া)</label>
                <input id="advance_months" name="advance_months" type="number" min="0" max="24" value="{{ old('advance_months', $listing->advance_months) }}" placeholder="যেমন: ২">
            </div>
            <div class="field">
                <label for="available_from">কবে থেকে ভাড়া শুরু</label>
                <input id="available_from" type="date" name="available_from" value="{{ old('available_from', $listing->available_from?->format('Y-m-d')) }}">
            </div>
            <div class="field">
                <label for="floor_level">তলা / ফ্লোর</label>
                <input id="floor_level" name="floor_level" maxlength="30" value="{{ old('floor_level', $listing->floor_level) }}" placeholder="যেমন: ৪র্থ তলা">
            </div>

            <h3 class="form-section-title">৩. রুম ও সুবিধাসমূহ</h3>
            <div class="field">
                <label for="bedrooms">বেডরুম</label>
                <input id="bedrooms" name="bedrooms" type="number" min="0" max="50" value="{{ old('bedrooms', $listing->bedrooms) }}">
            </div>
            <div class="field">
                <label for="bathrooms">বাথরুম</label>
                <input id="bathrooms" name="bathrooms" type="number" min="0" max="50" value="{{ old('bathrooms', $listing->bathrooms) }}">
            </div>
            <div class="field">
                <label for="size_sqft">আয়তন (বর্গফুট)</label>
                <input id="size_sqft" name="size_sqft" type="number" min="1" max="1000000" value="{{ old('size_sqft', $listing->size_sqft) }}">
            </div>
            <div class="field">
                <label for="gas_type">গ্যাস সংযোগ</label>
                <select id="gas_type" name="gas_type">
                    <option value="">বাছুন</option>
                    @foreach(config('tolet.gas_types') as $k => $label)
                        <option value="{{ $k }}" @selected(old('gas_type', $listing->gas_type) === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="electricity_type">বিদ্যুৎ মিটার</label>
                <select id="electricity_type" name="electricity_type">
                    <option value="">বাছুন</option>
                    @foreach(config('tolet.electricity_types') as $k => $label)
                        <option value="{{ $k }}" @selected(old('electricity_type', $listing->electricity_type) === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="features">অন্যান্য সুবিধা (কমা দিয়ে)</label>
                <input id="features" name="features" maxlength="250" value="{{ old('features', $listing->features) }}" placeholder="যেমন: খোলামেলা, মসজিদের কাছে">
            </div>

            <div class="field wide">
                <label>থাকছে যে সুবিধাসমূহ</label>
                @php($selectedAmenities = old('amenities', $listing->amenities ?? []))
                <div class="check-grid">
                    @foreach(config('tolet.amenities') as $k => $label)
                        <label class="check-pill">
                            <input type="checkbox" name="amenities[]" value="{{ $k }}" @checked(in_array($k, $selectedAmenities, true))>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="field wide">
                <label for="description">বিস্তারিত বিবরণ</label>
                <textarea id="description" name="description" maxlength="3000" placeholder="রুমের অবস্থা, আশেপাশের স্কুল/বাজার/মেট্রোরেল দূরত্ব, শর্তাবলি...">{{ old('description', $listing->description) }}</textarea>
            </div>

            <div class="field wide">
                <label for="photo">সম্পত্তির বাস্তব ছবি (JPG, PNG, WebP; সর্বোচ্চ ২ MB)</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                <img id="photo-preview" alt="ছবির প্রিভিউ" style="max-height:190px;max-width:100%;margin-top:10px;border-radius:10px;" @if($listing->photo) src="{{ asset('storage/'.$listing->photo) }}" @else hidden @endif>
            </div>

            <div class="wide actions">
                <button class="primary" type="submit">পর্যালোচনার জন্য জমা দিন</button>
                <a class="quiet" href="{{ route('mine') }}">বাতিল</a>
            </div>
        </form>

        <aside class="note">
            <h3>দ্রুত ভাড়া দেওয়ার টিপস</h3>
            <p>✓ <b>বাস্তব ছবি দিন:</b> ছবিসহ বিজ্ঞাপনে ৩ গুণ বেশি রেসপন্স আসে।</p>
            <p>✓ <b>খরচ পরিষ্কার রাখুন:</b> সার্ভিস চার্জ ও গ্যাস উল্লেখ করলে অযথা কল কমে।</p>
            <p>✓ <b>ভাড়াটিয়ার ধরন জানান:</b> পরিবার নাকি ব্যাচেলর তা স্পষ্ট করুন।</p>
            <p>✓ <b>WhatsApp নম্বর:</b> অফিস সময়েও ভাড়াটিয়ারা সহজে মেসেজ করতে পারবেন।</p>
            <hr style="border:0;border-top:1px solid #c6e4d6;margin:12px 0;">
            <p>অ্যাডমিন অনুমোদনের পর বিজ্ঞাপনটি <b>৩০ দিনের</b> জন্য প্রকাশিত থাকবে। আপনার নম্বর কেবল লগইন করা ব্যবহারকারীরা দেখতে পারবেন।</p>
        </aside>
    </div>
</div>
@endsection
