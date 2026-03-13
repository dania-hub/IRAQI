<?php
require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use App\Models\User;
use App\Models\Meal;

echo "=== TESTING API CART ADD ENDPOINT ===\n\n";

// Get test data
$user = User::first();
$meal = Meal::first();

if (!$user || !$meal) {
    echo "Error: No user or meal found in database\n";
    exit;
}

echo "Testing with User: {$user->name} (ID: {$user->id})\n";
echo "Testing with Meal: {$meal->name} (ID: {$meal->id})\n\n";

// Simulate the AJAX request to /api/cart/add
$postData = json_encode([
    'meal_id' => $meal->id,
    'quantity' => 1
]);

// Create a proper HTTP request
$request = Illuminate\Http\Request::create(
    '/api/cart/add',
    'POST',
    [],
    [],
    [],
    [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT' => 'application/json'
    ],
    $postData
);

// Start session and authenticate user
$session = $app->make('session');
$session->start();
$session->put('login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d', $user->id);
$session->save();

// Set the session on the request
$request->setLaravelSession($session);

echo "Session started and user authenticated\n";
echo "Making request to: {$request->getUri()}\n";
echo "Request data: {$postData}\n\n";

try {
    // Handle the request
    $response = $kernel->handle($request);
    
    echo "Response Status: {$response->getStatusCode()}\n";
    echo "Response Content: {$response->getContent()}\n";
    
    // Check if cart was actually created
    $cartCount = \App\Models\Cart::count();
    $cartItemCount = \App\Models\CartItem::count();
    echo "\nAfter request:\n";
    echo "Carts in database: $cartCount\n";
    echo "Cart items in database: $cartItemCount\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}

echo "\n=== TEST COMPLETE ===\n";
