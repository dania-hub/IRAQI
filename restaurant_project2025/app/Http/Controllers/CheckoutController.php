<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipping;
use App\Models\Payment;
use App\Models\Invoice;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * عرض صفحة الـ checkout مع بيانات السلة والحسابات.
     */
    public function show(Request $request)
    {
        // \Log::info('Entering CheckoutController@show');

        $cart = Cart::with('items.meal')
                    ->where('user_id', Auth::id())
                    ->firstOrFail();

        $subtotal = $cart->items
            ->filter(fn($i) => $i->meal !== null)
            ->sum(fn($i) => $i->quantity * $i->meal->price);

        $shippingCost = 0;
        $tax          = 0;
        $total        = $subtotal + $shippingCost + $tax;

        // \Log::info('Exiting CheckoutController@show', ['cart_id' => $cart->id, 'total' => $total]);

        return view('cart.checkout', compact('cart', 'subtotal', 'shippingCost', 'tax', 'total'));
    }

    /**
     * إنشاء Stripe PaymentIntent وإرجاع الـ client_secret للـ JS.
     */
    public function createStripeIntent(Request $request)
    {
        // \Log::info('Entering CheckoutController@createStripeIntent');

        $cart = Cart::with('items.meal')
                   ->where('user_id', Auth::id())
                   ->firstOrFail();

        $amountCents = intval(
            $cart->items
                ->filter(fn($i) => $i->meal !== null)
                ->sum(fn($i) => $i->quantity * $i->meal->price) * 100
        );

        if (app()->environment('local') && $amountCents < 50) {
            $amountCents = 100;
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount'   => $amountCents,
            'currency' => 'usd',
            'payment_method_types' => ['card'],
        ]);

        // \Log::info('Exiting CheckoutController@createStripeIntent', ['amountCents' => $amountCents]);

        return response()->json([
            'clientSecret' => $intent->client_secret
        ]);
    }

    /**
     * استلام بيانات النموذج وإنشاء Order + OrderItems + Shipping + Payment + Invoice.
     * يدعم Stripe و PayPal.
     */
   public function process(Request $request)
{
    // Add debugging to see what's being submitted
    \Log::info('CheckoutController@process - Request data:', [
        'all_data' => $request->all(),
        'payment_method' => $request->payment_method,
        'stripe_payment_intent' => $request->stripe_payment_intent,
        'stripe_payment_status' => $request->stripe_payment_status,
    ]);

    try {
        $request->validate([
            'first_name'             => 'required|string',
            'phone'                  => 'required|string',
            'country'                => 'required|string',
            'city'                   => 'required|string',
            'address'                => 'required|string',
            'postal'                 => 'required|string',
            'payment_method'         => 'required|in:stripe,paypal',
            'stripe_payment_intent'  => 'required_if:payment_method,stripe',
            'stripe_payment_status'  => 'required_if:payment_method,stripe',
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Validation failed in checkout process:', [
            'errors' => $e->errors(),
            'request_data' => $request->all()
        ]);
        throw $e;
    }
    
    // \Log::debug('Validated checkout request', ['user_id' => Auth::id()]);

    $cart = Cart::with('items.meal')
                ->where('user_id', Auth::id())
                ->firstOrFail();
    // \Log::debug('Loaded cart for checkout', ['cart_id' => $cart->id, 'user_id' => Auth::id()]);

    $validItems = $cart->items->filter(fn($item) => $item->meal !== null);
    if ($validItems->isEmpty()) {
        // \Log::warning('Checkout attempt with empty/invalid cart', ['user_id' => Auth::id(), 'cart_id' => $cart->id]);
        return back()->withErrors(['msg' => 'There are no valid meals in your cart.']);
    }

    $subtotal = $validItems->sum(fn($i) => $i->quantity * $i->meal->price);
    $shippingCost = 0;
    $tax = 0;
    $total = $subtotal + $shippingCost + $tax;
    // \Log::debug('Calculated totals', ['subtotal' => $subtotal, 'shipping' => $shippingCost, 'tax' => $tax, 'total' => $total]);

    if (app()->environment('local') && $total < 0.50) {
        $total = 1.00;
        // \Log::info('Adjusted total for local environment', ['total' => $total]);
    }

    DB::beginTransaction();

    try {
        if ($request->payment_method === 'stripe') {
            // \Log::info('Processing Stripe payment', ['intent_id' => $request->stripe_payment_intent]);
            // Verify PaymentIntent status with Stripe
            try {
                \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
                $intent = \Stripe\PaymentIntent::retrieve($request->stripe_payment_intent);
                // \Log::debug('Fetched PaymentIntent from Stripe', ['id' => $intent->id, 'status' => $intent->status]);
            } catch (\Exception $ex) {
                // \Log::error('Stripe PaymentIntent fetch failed', ['error' => $ex->getMessage()]);
                throw new \Exception('Could not verify payment with Stripe.');
            }
            if ($intent->status !== 'succeeded') {
                // \Log::warning('Stripe PaymentIntent not succeeded', ['id' => $intent->id, 'status' => $intent->status]);
                throw new \Exception('Payment was not successful.');
            }
        }

        $order = Order::create([
            'user_id'       => Auth::id(),
            'order_date'    => now(),
            'delivery_date' => now()->addDays(3),
            'status'        => 'pending',
            'note'          => $request->note,
            'discount'      => 0,
            'total'         => $total,
        ]);
        // \Log::info('Order created', ['order_id' => $order->id, 'user_id' => Auth::id()]);

        foreach ($validItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'meal_id'    => $item->meal_id,
                'quantity'   => $item->quantity,
                'unit_price' => $item->meal->price,
            ]);
        }
        // \Log::debug('Order items created', ['order_id' => $order->id, 'items_count' => $validItems->count()]);

        Shipping::create([
            'order_id'        => $order->id,
            'country'         => $request->country,
            'city'            => $request->city,
            'address'         => $request->address,
            'state'           => $request->state ?? null,
            'postal'          => $request->postal,
            'tracking_number' => null,
        ]);
        // \Log::debug('Shipping created', ['order_id' => $order->id]);

        if ($request->payment_method === 'stripe') {
            $status    = $intent->status;
            $reference = $intent->id;
            $payment = Payment::create([
                'order_id'         => $order->id,
                'user_id'          => Auth::id(),
                'payment_status'   => $status,
                'payment_date'     => now(),
                'cost'             => $total,
                'payment_reference'=> $reference,
            ]);
            // \Log::info('Stripe payment recorded', ['payment_id' => $payment->id, 'order_id' => $order->id]);

            Invoice::create([
                'order_id'     => $order->id,
                'payment_id'   => $payment->id,
                'user_id'      => Auth::id(),
                'invoice_date' => now(),
            ]);
            // \Log::info('Invoice created', ['order_id' => $order->id]);

            $cart->items()->delete();
            $cart->delete();
            // \Log::info('Cart cleared after successful payment', ['user_id' => Auth::id()]);

            DB::commit();
            // \Log::info('Checkout transaction committed', ['order_id' => $order->id]);

            return redirect()->route('myorders.show', $order->id)
                           ->with('success', 'Payment and order creation completed successfully!');
        } else {
            // PayPal processing
            // \Log::info('Processing PayPal payment', ['user_id' => Auth::id()]);
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('services.paypal'));
            $provider->getAccessToken();

            session(['paypal_order_id' => $order->id]);
            session(['paypal_order_total' => $total]);

            $paypalOrder = $provider->createOrder([
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => (string) $total,
                    ],
                ]],
            ]);
            // \Log::debug('PayPal order created', ['paypal_order' => $paypalOrder]);

            DB::commit();
            // \Log::info('Checkout transaction committed (PayPal)', ['order_id' => $order->order_id]);

            if (isset($paypalOrder['id']) && $paypalOrder['id'] != null) {
                foreach ($paypalOrder['links'] as $link) {
                    if ($link['rel'] == 'approve') {
                        // \Log::info('Redirecting to PayPal approval', ['url' => $link['href']]);
                        return redirect()->away($link['href']);
                    }
                }
            }
            // \Log::error('PayPal order creation failed', ['paypal_order' => $paypalOrder]);
            throw new \Exception('PayPal order creation failed');
        }
    } catch (\Throwable $e) {
        DB::rollBack();
        \Log::error('CheckoutController@process error', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'user_id' => Auth::id(),
            'request_data' => $request->all(),
        ]);
        
        // Return more specific error message based on the exception type
        $errorMessage = 'Payment failed, please try again.';
        if ($e instanceof \Illuminate\Validation\ValidationException) {
            $errorMessage = 'Please fill in all required fields correctly.';
        } elseif (strpos($e->getMessage(), 'Stripe') !== false) {
            $errorMessage = 'Payment processing failed. Please check your card details and try again.';
        } elseif (strpos($e->getMessage(), 'PayPal') !== false) {
            $errorMessage = 'PayPal payment failed. Please try again.';
        }
        
        return back()->withErrors(['msg' => $errorMessage]);
    }
}

// استبدال طريقة paypalCallback بالكود التالي:
public function paypalReturn(Request $request)
{
    $provider = $this->getPaypalProvider();
    $orderId = session('paypal_order_id');

    $response = $provider->capturePaymentOrder($request->token);

    if ($response['status'] === 'COMPLETED') {
        // حفظ بيانات الدفع
        Payment::create([
            'order_id' => $orderId,
            'payment_status' => 'completed',
            'payment_reference' => $response['id'],
            // ... باقي الحقول
        ]);

        return redirect()->route('myorders.show', $orderId)
                       ->with('success', 'تمت عملية الدفع بنجاح!');
    }

    return redirect()->route('checkout')
                   ->withErrors(['msg' => 'فشل في عملية الدفع عبر PayPal']);
}

public function paypalCancel()
{
    return redirect()->route('checkout')
                   ->withErrors(['msg' => 'تم إلغاء عملية الدفع']);
}

private function getPaypalProvider()
{
    $provider = new PayPalClient;
    $provider->setApiCredentials(config('services.paypal'));
    $provider->getAccessToken();
    return $provider;
}
}
