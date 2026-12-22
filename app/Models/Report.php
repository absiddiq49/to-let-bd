<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Report extends Model {
    protected $fillable = ['user_id','reason','details'];
    protected $casts = ['resolved_at'=>'datetime'];
    public function listing() { return $this->belongsTo(Listing::class); }
    public function user() { return $this->belongsTo(User::class); }
}
