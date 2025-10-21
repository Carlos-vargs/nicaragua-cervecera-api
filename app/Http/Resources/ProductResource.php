<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'stock' => (float) $this->stock,
            'type' => $this->type,
            'quantity' => $this->pivot->quantity ?? 0,
            'discount_type' => $this->discount_type,
            'discount_value' => (float) $this->discount_value,
            'currency' => $this->currency,
            'currency_symbol' => $this->currency == 'NIO' ? 'C$' : '$',
            'uploads' => UploadResource::collection($this->whenLoaded('uploads', $this->uploads)),
            'variants' => VariantResource::collection($this->whenLoaded('variants', $this->variants)),
        ];
    }
}
