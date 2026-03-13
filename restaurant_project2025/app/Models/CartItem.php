<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    // Use the default 'id' primary key (Laravel convention)
    // protected $primaryKey = 'item_id';  // Remove this line
    protected $fillable = ['cart_id', 'meal_id', 'quantity', 'variant_attributes'];

public function cart()
{
    return $this->belongsTo(\App\Models\Cart::class, 'cart_id', 'id');
}

public function meal()
{
    return $this->belongsTo(\App\Models\Meal::class, 'meal_id', 'id');
}

}
