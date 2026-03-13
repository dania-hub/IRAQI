<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\Invoice;



class Order extends Model
{protected $fillable = [
    'user_id',
    'order_date',
    'delivery_date',
    'status',
    'note',
    'discount',
    'total',
];
// app/Models/Order.php

protected $casts = [
    'order_date' => 'datetime',
    'delivery_date' => 'datetime',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];
    protected $primaryKey = 'id'; // Use the correct primary key

  public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}

public function items()
{
    return $this->hasMany(\App\Models\OrderItem::class, 'order_id');
}

public function shipping()
{
    return $this->hasOne(\App\Models\Shipping::class, 'order_id');
}

public function payment()
{
    return $this->hasOne(\App\Models\Payment::class, 'order_id');
}

public function invoices()
{
    return $this->hasMany(\App\Models\Invoice::class, 'order_id');
}

}
