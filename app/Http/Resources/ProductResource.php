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
    $images = $this->whenLoaded('uploads', function () {
      return $this->uploads
        ->filter(fn($u) => str_starts_with($u->type, 'image/'))
        ->map(fn($u) => [
          'id' => $u->id,
          'name' => $u->name,
          'type' => $u->type,
          'url' => $u->url,
        ])->values();
    }, []);

    return [
      'id' => $this->id,
      'name' => $this->name,
      'description' => $this->description,
      'price' => $this->price,
      'stock' => $this->stock,
      'type' => $this->type,
      'discount_type' => $this->discount_type,
      'discount_value' => $this->discount_value,
      'currency' => $this->currency,
      'currency_symbol' => $this->currency == 'NIO' ? 'C$' : '$',
      'images' => $images,
      // Kept for backward compatibility if frontend already using uploads
      'uploads' => UploadResource::collection($this->whenLoaded('uploads', $this->uploads)),
      'variants' => VariantResource::collection($this->whenLoaded('variants', $this->variants)),
    ];
  }
}
