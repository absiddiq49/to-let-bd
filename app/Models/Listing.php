<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Listing extends Model {
    protected $fillable = ['title','district','type','area','rent','description','features','available_from','service_charge','bedrooms','bathrooms','size_sqft'];
    protected $casts = ['expires_at'=>'datetime','available_from'=>'date'];
    public function reports() { return $this->hasMany(Report::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function scopeLive($q) { return $q->where('status','approved')->where('expires_at','>',now()); }
    public function isLive(): bool { return $this->status === 'approved' && $this->expires_at?->isFuture(); }
    public function getDisplayTitleAttribute(): string { return $this->title ?: $this->type.' — '.$this->area; }
    public function getDisplayStatusAttribute(): string {
        return $this->status==='approved' && !$this->expires_at?->isFuture() ? 'expired' : $this->status;
    }
}
