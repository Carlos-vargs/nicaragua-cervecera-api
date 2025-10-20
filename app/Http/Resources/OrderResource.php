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
            // Usar ProductResource solo si la relación está cargada
            'products' => ProductResource::collection($this->whenLoaded('products', $this->products)),
            'status' => $this->status,
            'notes' => $this->notes,
            // Usar InvoiceResource si existe la relación
            'invoice' => $this->whenLoaded('invoice', function () {
                return new InvoiceResource($this->invoice);
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
