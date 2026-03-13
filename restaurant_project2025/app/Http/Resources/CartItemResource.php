<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'item_id' => $this->id,
            'quantity' => $this->quantity,
            'variant_attributes' => json_decode($this->variant_attributes, true),
            'meal' => [
                'id' => $this->meal->id ?? null,
                'name' => $this->meal->name ?? null,
                'price' => $this->meal->price ?? null,
                'image' => $this->meal->image ?? null,
            ],
        ];
    }
}
