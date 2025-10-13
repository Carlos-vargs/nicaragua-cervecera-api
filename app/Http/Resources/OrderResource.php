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
        'number' => $this->table?->number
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
      'invoice' => $this->when($this->invoice, function () {
        return [
          'id' => $this->invoice->id,
          'subtotal' => $this->invoice->subtotal,
          'iva' => $this->invoice->iva,
          'total' => $this->invoice->total,
          'payment_method' => $this->invoice->payment_method,
          'currency' => $this->invoice->currency,
          'created_at' => $this->invoice->created_at,
        ];
      }),
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ];
  }
}
