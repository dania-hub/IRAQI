<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // عرض صفحة الدفع
    public function payment(Order $order)
    {
        return view('orders.payment', compact('order'));
    }

    // تأكيد الدفع
    public function pay(Request $request, Order $order)
    {
        $order->update([
            'status' => 'paid',
            'payment_method' => $request->payment_method,
        ]);

        return redirect()->route('menu')->with('success', '✅ تم الدفع بنجاح، شكرًا لطلبك!');
    }
}

