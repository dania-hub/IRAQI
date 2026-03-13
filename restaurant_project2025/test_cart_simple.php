<?php

echo "=== TESTING CART FUNCTIONALITY ===\n\n";

// Test with authenticated cURL request simulation
$testUserId = 3; // The test user we just created
$mealId = 1;

// First, let's check our database has the data we need
$userExists = file_get_contents("http://127.0.0.1:8002/api/user-exists?id=$testUserId");
echo "Test user check: " . ($userExists ? "EXISTS" : "NOT FOUND") . "\n";

echo "Testing cart API endpoint...\n";

$postData = json_encode([
    'meal_id' => $mealId,
    'quantity' => 1
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8002/api/cart/add');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, 'test_cookies.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, 'test_cookies.txt');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response Code: $httpCode\n";
echo "Response: $response\n";

echo "\n=== TEST COMPLETE ===\n";
