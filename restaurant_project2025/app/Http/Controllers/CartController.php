<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartItemRequest;
use App\Http\Resources\CartItemResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Meal; 

class CartController extends Controller
{
    public function index()
    {
        $cartItems = collect();
        $total = 0;

        if (Auth::check()) {
            $user = Auth::user();
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $cartItems = $cart->items()->with(['meal'])->get();

            $total = $cartItems->sum(function ($item) {
                if (!$item->meal) {
                    return 0;
                }
                return $item->quantity * $item->meal->price;
            });
        }

        if (request()->wantsJson()) {
            return response()->json([
                'cartItems' => CartItemResource::collection($cartItems),
                'total' => $total
            ]);
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(CartItemRequest $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add to cart'
            ], 401);
        }

        try {
            // Find the meal from the request
            $meal = Meal::findOrFail($request->meal_id);

            $cart = Cart::firstOrCreate(['user_id' => Auth::user()->id]);
            $variantAttributes = json_encode($request->variant ?? []);

            $quantity = $request->input('quantity', 1);

            // Search by meal_id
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
                    'cartItem' => new CartItemResource($existingItem)
                ]);
            } else {
                $newItem = $cart->items()->create([
                    'meal_id' => $meal->id,
                    'quantity' => $quantity,
                    'variant_attributes' => $variantAttributes
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Meal added to cart',
                    'cartCount' => $cart->items()->sum('quantity'),
                    'cartItem' => new CartItemResource($newItem)
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Cart Add Error: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again later.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function remove($itemId)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Please login to remove items');
        }

        $cartItem = CartItem::find($itemId);
        if ($cartItem && Auth::user()->id === $cartItem->cart->user_id) {
            $cartItem->delete();
            return back()->with('success', 'تم إزالة الوجبة من السلة بنجاح.');
        }

        return back()->with('error', 'Item not found or unauthorized');
    }

    public function update(Request $request, $itemId)
    {
        if (!Auth::check()) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Please login to update cart'], 401);
            }
            return back()->with('error', 'Please login to update cart');
        }

        $cartItem = CartItem::find($itemId);
        if (!$cartItem) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Cart item not found'], 404);
            }
            return back()->with('error', 'Cart item not found');
        }

        if (Auth::user()->id !== $cartItem->cart->user_id) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action'], 403);
            }
            return back()->with('error', 'Unauthorized action');
        }

        $quantity = max(1, intval($request->input('quantity', 1)));
        $cartItem->update(['quantity' => $quantity]);

        if ($request->wantsJson()) {
            $cart = Cart::with('items.meal')->find($cartItem->cart_id);
            $newTotal = $cart->items
                ->filter(fn($item) => $item->meal !== null)
                ->sum(fn($item) => $item->quantity * $item->meal->price);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الكمية بنجاح',
                'cartCount' => $cart->items()->sum('quantity'),
                'newTotal' => number_format($newTotal, 2)
            ]);
        }

        return back()->with('success', 'تم تحديث الكمية.');
    }
}
