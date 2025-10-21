<?php

namespace App\Http\Resources;

use App\Helpers\AmountHelper;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $productCurrency = $this->order?->products->first()?->currency;
        $productCurrencySymbol = $productCurrency === 'USD' ? '$' : 'C$';
        $invoiceCurrencySymbol = $this->currency === 'USD' ? '$' : 'C$';

        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'currency' => $this->currency,

            // Valores en centavos
            'subtotal_cents' => $this->subtotal,
            'iva_cents' => $this->iva,
            'total_cents' => $this->total,
            'amount_received_cents' => $this->amount_received,
            'change_cents' => $this->change,

            // Valores normalizados (no formateados, solo monto normal)
            'subtotal' => AmountHelper::toNormalAmount($this->subtotal),
            'iva' => AmountHelper::toNormalAmount($this->iva),
            'total' => AmountHelper::toNormalAmount($this->total),
            'amount_received' => AmountHelper::toNormalAmount($this->amount_received),
            'change' => AmountHelper::toNormalAmount($this->change),

            // Valores formateados
            'subtotal_formatted' => $productCurrencySymbol . ' ' . number_format(AmountHelper::toNormalAmount($this->subtotal), 2),
            'iva_formatted' => $productCurrencySymbol . ' ' . number_format(AmountHelper::toNormalAmount($this->iva), 2),
            'total_formatted' => $productCurrencySymbol . ' ' . number_format(AmountHelper::toNormalAmount($this->total), 2),
            'amount_received_formatted' => $invoiceCurrencySymbol . ' ' . number_format(AmountHelper::toNormalAmount($this->amount_received), 2),
            'change_formatted' => $productCurrencySymbol . ' ' . number_format(AmountHelper::toNormalAmount($this->change), 2),

            // Moneda y símbolo del producto
            'product_currency' => $productCurrency,
            'product_currency_symbol' => $productCurrencySymbol,

            // Moneda del invoice
            'invoice_currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'order' => new OrderResource($this->whenLoaded('order')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
