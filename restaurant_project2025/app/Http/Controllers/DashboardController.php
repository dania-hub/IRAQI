<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Reservation;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        // 1) احسب الأعداد
        $messagesCount     = Message::count();
        $reservationsCount = Reservation::count();
        $ordersCount       = Order::count();

        // 2) مرّرهم إلى view المسار admin.dashboard
        return view('admin.dashboard', compact(
            'messagesCount',
            'reservationsCount',
            'ordersCount'
        ));
    }
}
