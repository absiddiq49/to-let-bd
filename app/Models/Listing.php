<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    protected $fillable = [
        'title',
        'district',
        'type',
        'area',
        'rent',
        'description',
        'features',
        'available_from',
        'service_charge',
        'bedrooms',
        'bathrooms',
        'size_sqft',
        'owner_type',
        'tenant_preference',
        'gas_type',
        'floor_level',
        'advance_months',
        'water_bill',
        'electricity_type',
        'whatsapp',
        'amenities',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'available_from' => 'date',
        'amenities' => 'array',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeLive($q)
    {
        return $q->where('status', 'approved')->where('expires_at', '>', now());
    }

    public function isLive(): bool
    {
        return $this->status === 'approved' && $this->expires_at?->isFuture();
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->title ?: $this->type.' — '.$this->area;
    }

    public function getDisplayStatusAttribute(): string
    {
        return $this->status === 'approved' && !$this->expires_at?->isFuture() ? 'expired' : $this->status;
    }

    public function getTotalMonthlyCostAttribute(): int
    {
        return (int) $this->rent + (int) ($this->service_charge ?? 0) + (int) ($this->water_bill ?? 0);
    }

    public function getAdvanceAmountAttribute(): ?int
    {
        if (!$this->advance_months) {
            return null;
        }
        return (int) $this->rent * (int) $this->advance_months;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $raw = $this->whatsapp ?: $this->user?->phone;
        if (!$raw) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            $digits = '88'.$digits;
        }
        $text = rawurlencode('আসসালামু আলাইকুম, টু-লেট খুঁজি-তে আপনার "'.$this->display_title.'" ('.$this->area.', '.$this->district.') বিজ্ঞাপনটি সম্পর্কে জানতে চাই।');
        return "https://wa.me/{$digits}?text={$text}";
    }

    public function getAmenitiesListAttribute(): array
    {
        $map = config('tolet.amenities', []);
        $items = [];
        foreach (($this->amenities ?? []) as $key) {
            if (isset($map[$key])) {
                $items[$key] = $map[$key];
            }
        }
        return $items;
    }

    public function getIsImmediateAttribute(): bool
    {
        return !$this->available_from || $this->available_from->lessThanOrEqualTo(now()->endOfDay());
    }

    public function getAvailableMonthLabelAttribute(): string
    {
        if ($this->status === 'rented') {
            return 'ভাড়া হয়ে গেছে';
        }
        if ($this->is_immediate) {
            return 'এখনই খালি';
        }
        $bnMonths = [
            1 => 'জানুয়ারি', 2 => 'ফেব্রুয়ারি', 3 => 'মার্চ', 4 => 'এপ্রিল',
            5 => 'মে', 6 => 'জুন', 7 => 'জুলাই', 8 => 'আগস্ট',
            9 => 'সেপ্টেম্বর', 10 => 'অক্টোবর', 11 => 'নভেম্বর', 12 => 'ডিসেম্বর',
        ];
        $bnDigits = ['0'=>'০','1'=>'১','2'=>'২','3'=>'৩','4'=>'৪','5'=>'৫','6'=>'৬','7'=>'৭','8'=>'৮','9'=>'৯'];
        $month = $bnMonths[(int) $this->available_from->format('n')] ?? $this->available_from->format('F');
        $year = strtr($this->available_from->format('Y'), $bnDigits);
        return $month.' '.$year;
    }

    public function scopeForMonth($q, string $month)
    {
        if ($month === 'now') {
            return $q->where(fn ($sub) => $sub->whereNull('available_from')->orWhereDate('available_from', '<=', now()->toDateString()));
        }
        if (preg_match('/^\d{4}-\d{2}$/', $month)) {
            [$y, $m] = explode('-', $month);
            return $q->whereYear('available_from', (int) $y)->whereMonth('available_from', (int) $m);
        }
        return $q;
    }
}
