<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Recipe extends Model {
    protected $fillable = ['title','description','category','cooking_minutes','servings','instructions','image_url'];
    public function ingredients() { return $this->hasMany(RecipeIngredient::class); }
    public function cookingLogs() { return $this->hasMany(CookingLog::class); }
}
