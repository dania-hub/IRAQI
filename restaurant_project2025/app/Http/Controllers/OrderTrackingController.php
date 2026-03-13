<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderTrackingController extends Controller
{
    // 1) عرض ملخص وقائمة الطلبات
    public function index()
    {
        // \Log::info('Entering OrderTrackingController@index', ['user_id' => Auth::id()]);
        $userId = Auth::id();
        $orders = Order::where('user_id', $userId)
                       ->orderBy('order_date','desc')
                       ->get();

        // إحصائيات الحالة
        $summary = [
            'total'      => $orders->count(),
            'pending'    => $orders->where('status','pending')->count(),
            'processing' => $orders->where('status','processing')->count(),
            'shipped'    => $orders->where('status','shipped')->count(),
            'delivered'  => $orders->where('status','delivered')->count(),
            'cancelled'  => $orders->where('status','cancelled')->count(),
        ];

        // \Log::info('Exiting OrderTrackingController@index', ['orders_count' => $orders->count()]);
        return view('myorders.index', compact('orders','summary'));
    }

    // 2) عرض تفاصيل طلب محدد
   public function show($orderId)
{
  // In your OrderTrackingController or wherever you're fetching the order
$order = Order::with([
    'items.meal', // Eager load meal relation (Meal has no images relationship)
    'shipping',
    'payment',
    'user'
])->findOrFail($orderId);
    return view('myorders.show', compact('order'));
}

// Allow user to cancel a pending order
public function cancel($orderId, Request $request)
{
    $userId = Auth::id();
    $order = Order::where('id', $orderId)->where('user_id', $userId)->firstOrFail();

    // Only allow cancelling of pending orders
    if ($order->status !== 'pending') {
        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'لا يمكن إلغاء هذا الطلب.'], 422);
        }
        return redirect()->back()->with('error', 'لا يمكن إلغاء هذا الطلب.');
    }

    $order->status = 'cancelled';
    $order->save();

    if ($request->wantsJson() || $request->expectsJson()) {
        return response()->json(['success' => true, 'message' => 'تم إلغاء الطلب بنجاح.']);
    }

    return redirect()->route('myorders.index')->with('success', 'تم إلغاء الطلب بنجاح.');
}

    // 3) عرض صفحة تتبع الطلب
    public function track()
    {
        // \Log::info('Entering OrderTrackingController@track');
        return view('myorders.track');
    }
}
