<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;

// Debug route that bypasses CSRF for testing
Route::post('/debug/cart/add', function(\Illuminate\Http\Request $request) {
    try {
        // Create a simple test request
        $cartController = new CartController();
        
        // Manually validate required data
        if (!$request->has('meal_id')) {
            return response()->json(['error' => 'meal_id is required'], 422);
        }
        
        // Create a mock CartItemRequest 
        $mockRequest = new \App\Http\Requests\CartItemRequest();
        $mockRequest->replace($request->all());
        
        return $cartController->add($mockRequest);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->middleware('web');
