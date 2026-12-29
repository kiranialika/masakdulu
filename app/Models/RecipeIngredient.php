<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RecipeIngredient extends Model {
    protected $fillable = ['recipe_id','ingredient_id','name','quantity','unit','is_optional'];
    protected $casts = ['is_optional'=>'boolean','quantity'=>'float'];
    public function recipe() { return $this->belongsTo(Recipe::class); }
    public function ingredient() { return $this->belongsTo(Ingredient::class); }
}
