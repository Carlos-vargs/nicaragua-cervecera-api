<?php

namespace App\Http\Resources;

use App\Http\Requests\StoreVariantRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price_modifier' => (float) $this->price_modifier,
            'currency' => $this->currency,
            'currency_symbol' => $this->currency == 'NIO' ? 'C$' : '$',
        ];
    }
}
