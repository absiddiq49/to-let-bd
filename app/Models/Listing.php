<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Listing extends Model {
    protected $fillable = ['district', 'type', 'area', 'rent'];
    protected $casts = ['expires_at' => 'datetime'];
    public function reports() { return $this->hasMany(Report::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function scopeLive($q) { return $q->where('status', 'approved')->where('expires_at', '>', now()); }
}
