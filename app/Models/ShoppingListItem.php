<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ShoppingListItem extends Model {
    protected $fillable = ['user_id','name','quantity','unit','is_checked'];
    protected $casts = ['is_checked'=>'boolean','quantity'=>'float'];
    public function user() { return $this->belongsTo(User::class); }
}
