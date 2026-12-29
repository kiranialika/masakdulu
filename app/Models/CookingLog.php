<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CookingLog extends Model {
    protected $fillable = ['user_id','recipe_id','cooked_at','saved_estimated_amount','rescued_items_count'];
    protected $casts = ['cooked_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function recipe() { return $this->belongsTo(Recipe::class); }
}
