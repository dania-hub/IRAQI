<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API route to add to cart - use web_no_csrf middleware for sessions without CSRF
Route::middleware(['web_no_csrf'])->post('/cart/add', function(\Illuminate\Http\Request $request) {
    try {
        // Check if user is logged in
        if (!\Illuminate\Support\Facades\Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items to cart'
            ], 401);
        }
        
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Find the meal
        $meal = \App\Models\Meal::findOrFail($request->meal_id);
        
        // Create or get cart
        $cart = \App\Models\Cart::firstOrCreate(['user_id' => $user->id]);
        
        $quantity = $request->input('quantity', 1);
        $variantAttributes = json_encode($request->variant ?? []);

        // Check if item already exists
        $existingItem = $cart->items()
            ->where('meal_id', $meal->id)
            ->where('variant_attributes', $variantAttributes)
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $quantity;
            $existingItem->update(['quantity' => $newQuantity]);
            
            return response()->json([
                'success' => true,
                'message' => 'Meal quantity updated in cart',
                'cartCount' => $cart->items()->sum('quantity'),
                'cartItem' => $existingItem
            ]);
        } else {
            // Add new item to cart
            $newItem = $cart->items()->create([
                'meal_id' => $meal->id,
                'quantity' => $quantity,
                'variant_attributes' => $variantAttributes
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Meal added to cart',
                'cartCount' => $cart->items()->sum('quantity'),
                'cartItem' => $newItem
            ]);
        }
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Cart update API endpoint
Route::middleware(['web'])->patch('/cart/update/{itemId}', function(\Illuminate\Http\Request $request, $itemId) {
    try {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to update cart'
            ], 401);
        }

        $cartItem = \App\Models\CartItem::find($itemId);
        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found'
            ], 404);
        }

        // Check if the cart item belongs to the current user
        if (Auth::user()->id !== $cartItem->cart->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action'
            ], 403);
        }

        $quantity = $request->input('quantity', 1);
        if ($quantity < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Quantity must be at least 1'
            ], 400);
        }

        $cartItem->update(['quantity' => $quantity]);

        // Calculate new cart total
        $cart = $cartItem->cart;
        $newTotal = $cart->items()
            ->with('meal')
            ->get()
            ->filter(fn($item) => $item->meal !== null)
            ->sum(fn($item) => $item->quantity * $item->meal->price);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكمية بنجاح',
            'cartCount' => $cart->items()->sum('quantity'),
            'newTotal' => number_format($newTotal, 2)
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'خطأ في تحديث السلة: ' . $e->getMessage()
        ], 500);
    }
});
