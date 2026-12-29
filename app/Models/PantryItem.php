<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
class PantryItem extends Model {
    protected $fillable = ['user_id','ingredient_id','name','quantity','unit','purchase_date','expiry_date','location','estimated_price'];
    protected $casts = ['purchase_date'=>'date:Y-m-d','expiry_date'=>'date:Y-m-d','quantity'=>'float'];
    protected $appends = ['status','status_label','days_left'];
    public function user() { return $this->belongsTo(User::class); }
    public function ingredient() { return $this->belongsTo(Ingredient::class); }
    public function getDaysLeftAttribute(): int { return (int) Carbon::today()->diffInDays(Carbon::parse($this->expiry_date), false); }
    public function getStatusAttribute(): string {
        if ($this->days_left < 0) return 'kedaluwarsa';
        if ($this->days_left <= 2) return 'perhatian';
        return 'segar';
    }
    public function getStatusLabelAttribute(): string {
        return ['segar'=>'Segar','perhatian'=>'Perhatian','kedaluwarsa'=>'Kedaluwarsa'][$this->status];
    }
}
