<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
   use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];
    
    public function orderItems()
{
    return $this->hasMany(\App\Models\OrderItem::class, 'meal_id', 'id');
}

public function cartItems()
{
    return $this->hasMany(\App\Models\CartItem::class, 'meal_id', 'id');
}

}
