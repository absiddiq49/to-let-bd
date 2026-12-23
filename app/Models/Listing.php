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
        $text = rawurlencode('আসসালামু আলাইকুম, বাসাভাড়া বিডি-তে আপনার "'.$this->display_title.'" ('.$this->area.', '.$this->district.') বিজ্ঞাপনটি সম্পর্কে জানতে চাই।');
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
}
