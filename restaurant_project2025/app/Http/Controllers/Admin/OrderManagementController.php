<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderManagementController extends Controller
{
   public function index()
{
   $orders = Order::with(['user', 'items', 'shipping', 'payment'])->get();

    $orders = $orders->map(function ($order) {
        $order->user_name = $order->user->name ?? 'غير معروف';
        $order->order_date = $order->created_at->format('Y-m-d');
        // Use unit_price from OrderItem (fallback to price if present) to compute amount
        $order->amount = $order->items->sum(fn ($item) => ((float)($item->unit_price ?? $item->price ?? 0)) * ((int)($item->quantity ?? 0)));
        $order->shipping_address = optional($order->shipping)->address;
        $order->payment_method = optional($order->payment)->payment_method;
        $order->payment_status = optional($order->payment)->payment_status;
        // If the orders table doesn't have an order_number column, provide a readable fallback
        $order->order_number = $order->order_number ?? ('#' . str_pad($order->id, 6, '0', STR_PAD_LEFT));
        return $order;
    });

    // لجلب الإحصائيات حسب الحالات
    $allStatuses = [
        'processing' => 'قيد المعالجة',
        'on_delivery' => 'تم الشحن',
        'delivered' => 'تم التسليم'
    ];

    $statusCounts = array_fill_keys(array_keys($allStatuses), 0);
    $counts = Order::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status')->toArray();
    foreach ($counts as $status => $count) {
        if (isset($statusCounts[$status])) {
            $statusCounts[$status] = $count;
        }
    }

    return view('admin.OrderManagement', compact('orders', 'statusCounts', 'allStatuses'));
}

public function bulkUpdate(Request $request)
{
    $request->validate([
        'order_ids' => 'required|array',
        'status' => 'required|string|in:processing,on_delivery,delivered',
    ]);

    Order::whereIn('id', $request->order_ids)->update(['status' => $request->status]);

    return response()->json(['message' => '✅ تم تحديث الحالة للطلبات المحددة.']);
}
public function getStatusCounts()
{
    $allStatuses = [
        'processing' => 'قيد المعالجة',
        'on_delivery' => 'تم الشحن',
        'delivered' => 'تم التسليم'
    ];

    $statusCounts = array_fill_keys(array_keys($allStatuses), 0);

    $counts = Order::selectRaw('status, COUNT(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();

    foreach ($counts as $status => $count) {
        if (isset($statusCounts[$status])) {
            $statusCounts[$status] = $count;
        }
    }

    return response()->json([
        'counts' => $statusCounts,
        'labels' => $allStatuses
    ]);
}
}
