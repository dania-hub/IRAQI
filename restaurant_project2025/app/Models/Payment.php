<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'payment_status',
        'payment_date',
        'cost',
        'payment_reference',
    ];


public function order()
{
    return $this->belongsTo(\App\Models\Order::class, 'order_id');
}

public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}

}