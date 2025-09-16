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
      'price' => $this->price,
      'stock' => $this->stock,
      'type' => $this->type,
      'discount_type' => $this->discount_type,
      'discount_value' => $this->discount_value,
      'uploads' => UploadResource::collection($this->uploads),
    ];
  }
}
