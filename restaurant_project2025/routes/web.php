<?php
use App\Http\Controllers\AdminMessageController;
use App\Http\Controllers\AdminReservationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MealController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PublicMenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderTrackingController;
use App\Models\Meal;
use App\Http\Middleware\isAdmin;
use App\Http\Controllers\DashboardController;


use App\Http\Controllers\Admin\OrderManagementController;

Route::middleware(['auth', isAdmin::class])->group(function () {
    Route::get('/admin/OrderManagement', [OrderManagementController::class, 'index'])->name('admin.OrderManagement');
});
Route::post('/admin/orders/bulk-update', [OrderManagementController::class, 'bulkUpdate'])->name('orders.bulkUpdate');
Route::get('/admin/order-status-counts', [OrderManagementController::class, 'getStatusCounts'])->name('orders.statusCounts');


Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
//الروت بتاع الدفع بالسترايب 

    // Show checkout page
    Route::get('/paypal/return', [CheckoutController::class, 'paypalReturn'])->name('paypal.return');
    Route::get('/paypal/cancel', [CheckoutController::class, 'paypalCancel'])->name('paypal.cancel');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/stripe-intent', [CheckoutController::class, 'createStripeIntent'])->name('checkout.stripe.intent');
    Route::get('/checkout/paypal-callback', [CheckoutController::class, 'paypalCallback'])->name('checkout.paypal.callback');
//هادم عمليات الدفع في كنترولر الاوردر
Route::get('/orders/{order}/payment', [OrderController::class, 'payment'])->name('orders.payment');
Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');

 // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

    // Fallback for direct GET requests (prevents 405 when someone visits /cart/add in browser)
    Route::get('/cart/add', function () {
        return redirect()->route('menu');
    });

    // accept meal_id in POST body (used by AJAX) instead of route param
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/remove/{itemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/update/{itemId}', [CartController::class, 'update'])->name('cart.update');

// Simple test route to verify POST is working
Route::post('/test-cart', function(\Illuminate\Http\Request $request) {
    return response()->json(['success' => true, 'data' => $request->all()]);
});

Route::redirect('/', '/menu');

// Debug route for Stripe testing
Route::get('/stripe-debug', function() {
    return view('stripe-debug');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/menu'); // ✅ وليس redirect()->route('menu') لأن الأخيرة قد ترسل GET لكن بعد POST
})->name('logout');



/**
 * تسجيل الخروج
 */



/**
 * إعادة التوجيه بعد تسجيل الدخول
 */

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');
// التوجيه بعد تسجيل الدخول
Route::get('/redirect', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }
    return redirect('/');
})->middleware(['auth']);
//مستخدم عادي 


Route::get('/reservation', [ReservationController::class, 'create'])->name('reservation.create');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');

// عرض الوجبات للزائر
Route::get('/menu', [PublicMenuController::class, 'index'])->name('menu');

Route::get('/contact', [MessageController::class, 'create'])->name('contact.create');
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');
// مجموعة المدير
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

Route::get('/reservations', [AdminReservationController::class, 'index'])->name('admin.reservations');
Route::post('/reservations/confirm/{id}', [AdminReservationController::class, 'confirm'])->name('admin.reservations.confirm');
Route::delete('/reservations/delete/{id}', [AdminReservationController::class, 'destroy'])->name('admin.reservations.delete');




    Route::delete('/meals/{id}', [MealController::class, 'destroy'])->name('meals.destroy');
    Route::put('/meals/{id}', [MealController::class, 'update'])->name('meals.update');

    Route::get('/messages', [AdminMessageController::class, 'index'])->name('admin.messages');
    Route::post('/messages/read/{id}', [AdminMessageController::class, 'markAsRead'])->name('admin.messages.read');
    Route::delete('/messages/delete/{id}', [AdminMessageController::class, 'destroy'])->name('admin.messages.delete');

    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('admin.reservations');
    Route::post('/reservations/confirm/{id}', [AdminReservationController::class, 'confirm'])->name('admin.reservations.confirm');
    Route::delete('/reservations/delete/{id}', [AdminReservationController::class, 'destroy'])->name('admin.reservations.delete');

     Route::get('/meals/{id}/edit', [MealController::class, 'edit'])->name('meals.edit');
route::post('/meals', [MealController::class, 'store'])->name('meals.store');
      Route::get('/meals', [MealController::class, 'index'])->name('meals.index');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
}

);
require __DIR__.'/auth.php';

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/admin/orders', [OrderManagementController::class, 'index'])->name('admin.orders');
 Route::get('/myorders', [OrderTrackingController::class, 'index'])
         ->name('myorders.index');

    Route::get('/myorders/{order}', [OrderTrackingController::class, 'show'])
         ->name('myorders.show');

    // Allow users to cancel their pending orders
    Route::post('/myorders/{order}/cancel', [OrderTrackingController::class, 'cancel'])
         ->middleware('auth')
         ->name('myorders.cancel');