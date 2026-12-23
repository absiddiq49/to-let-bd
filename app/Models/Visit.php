<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'listing_id',
        'user_id',
        'preferred_date',
        'preferred_time',
        'message',
        'status',
        'owner_note',
    ];

    protected $casts = [
        'preferred_date' => 'date',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
