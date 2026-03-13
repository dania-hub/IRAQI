<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\Auth::loginUsingId(1);
$request = \App\Http\Requests\CartItemRequest::create('/cart/add', 'POST', ['meal_id' => 4, 'quantity' => 1]);
$controller = new \App\Http\Controllers\CartController();
$response = $controller->add($request);
echo $response->getContent();
