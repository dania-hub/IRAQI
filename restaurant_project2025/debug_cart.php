<?php
require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create a request
$request = Illuminate\Http\Request::create('/');
$response = $kernel->handle($request);

use App\Models\User;
use App\Models\Meal;
use App\Models\Cart;
use App\Models\CartItem;

echo "=== DEBUGGING CART FUNCTIONALITY ===\n\n";

// Check if we have users
$userCount = User::count();
echo "Users in database: $userCount\n";

// Check if we have meals
$mealCount = Meal::count();
echo "Meals in database: $mealCount\n";

if ($mealCount > 0) {
    $firstMeal = Meal::first();
    echo "First meal: " . $firstMeal->name . " - Price: " . $firstMeal->price . "\n";
}

// Check carts
$cartCount = Cart::count();
echo "Carts in database: $cartCount\n";

// Check cart items
$cartItemCount = CartItem::count();
echo "Cart items in database: $cartItemCount\n";

if ($cartItemCount > 0) {
    echo "\nCart Items Details:\n";
    $items = CartItem::with(['cart', 'meal'])->get();
    foreach ($items as $item) {
        echo "- Item ID: {$item->id}, Cart ID: {$item->cart_id}, Meal: " . 
             ($item->meal ? $item->meal->name : 'NULL') . 
             ", Quantity: {$item->quantity}\n";
    }
}

// Test if we can create a test cart item
if ($userCount > 0 && $mealCount > 0) {
    $testUser = User::first();
    $testMeal = Meal::first();
    
    echo "\nTesting cart creation with User: {$testUser->name} and Meal: {$testMeal->name}\n";
    
    try {
        $cart = Cart::firstOrCreate(['user_id' => $testUser->id]);
        echo "Cart created/found with ID: {$cart->id}\n";
        
        // Try to add an item
        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'meal_id' => $testMeal->id,
            'quantity' => 1,
            'variant_attributes' => '{}'
        ]);
        
        echo "Cart item created successfully with ID: {$cartItem->id}\n";
        
        // Clean up test data
        $cartItem->delete();
        echo "Test cart item cleaned up\n";
        
    } catch (Exception $e) {
        echo "Error creating cart item: " . $e->getMessage() . "\n";
    }
}

echo "\n=== DEBUG COMPLETE ===\n";
