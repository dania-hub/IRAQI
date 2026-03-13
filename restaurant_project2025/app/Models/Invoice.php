<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'order_id',
        'payment_id',
        'user_id',
        'invoice_date',
        // Add other fillable fields here
    ];

    // Add your relationships and other methods here
   public function order()
{
    return $this->belongsTo(\App\Models\Order::class, 'order_id', 'id');
}

public function payment()
{
    return $this->belongsTo(\App\Models\Payment::class, 'payment_id', 'id');
}

public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
}

}