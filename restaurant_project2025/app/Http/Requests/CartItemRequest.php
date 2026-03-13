<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow the request to be validated; authentication is checked in the controller
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // meal_id is required for adding to cart
            'meal_id' => 'required|integer|exists:meals,id',

            // quantity is optional for simple add-to-cart actions (defaults to 1 in controller)
            'quantity' => 'nullable|integer|min:1|max:100',
            'variant.color' => 'sometimes|string',
            'variant.storage' => 'sometimes|string',
        ];
    }
}
