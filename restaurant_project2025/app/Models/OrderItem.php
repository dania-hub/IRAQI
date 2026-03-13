<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $primaryKey = 'id';
protected $fillable = ['order_id', 'meal_id', 'quantity', 'unit_price'];

public function order()
{
    return $this->belongsTo(\App\Models\Order::class, 'order_id', 'id');
}

public function meal()
{
    return $this->belongsTo(\App\Models\Meal::class, 'meal_id', 'id');
}

}
