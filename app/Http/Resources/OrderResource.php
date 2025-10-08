<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
  public function toArray($request)
  {
    return [
      'id' => $this->id,
      'user' => [
        'id' => $this->user?->id,
        'name' => $this->user?->name,
        'email' => $this->user?->email,
      ],
      'table' => [
        'id' => $this->table?->id,
        'code' => $this->table?->code,
        'state' => $this->table?->state,
      ],
      'products' => $this->products->map(function ($product) {
        return [
          'id' => $product->id,
          'name' => $product->name,
          'price' => $product->pivot->price,
          'quantity' => $product->pivot->quantity,
          'total' => $product->pivot->total,

        ];
      }),
      'status' => $this->status,
      'notes' => $this->notes,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ];
  }
}
