<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{ 
    protected $primaryKey = 'id';
    protected $fillable = [
        'order_id', 
        'shipping_date', 
        'delivery_date', 
        'country', 
        'city', 
        'address', 
        'state', 
        'postal', 
        'tracking_number'
    ];

public function order()
{
    return $this->belongsTo(\App\Models\Order::class, 'order_id');
}

}
