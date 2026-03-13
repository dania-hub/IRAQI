<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::create(
        '/cart/add',
        'POST',
        [],
        [],
        [],
        ['HTTP_ACCEPT' => 'application/json'],
        json_encode(['meal_id' => 1, 'quantity' => 1])
    )
);
echo $response->getContent();
