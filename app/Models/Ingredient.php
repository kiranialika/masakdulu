<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ingredient extends Model {
    protected $fillable = ['name','category','default_unit','estimated_price','shelf_life_days'];
    protected $casts = ['estimated_price' => 'integer', 'shelf_life_days' => 'integer'];
}
