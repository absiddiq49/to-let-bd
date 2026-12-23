<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WantedPost extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'district',
        'area',
        'type',
        'tenant_preference',
        'max_budget',
        'bedrooms',
        'move_in_date',
        'details',
        'status',
    ];

    protected $casts = [
        'move_in_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }
}
