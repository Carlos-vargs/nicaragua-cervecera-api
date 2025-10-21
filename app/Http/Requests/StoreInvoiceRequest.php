<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('Crear Facturas');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'exists:orders,id'],
            'subtotal' => ['required', 'integer', 'min:0'],
            'iva' => ['required', 'integer', 'min:0'],
            'total' => ['required', 'integer', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:255'],
            'currency' => ['nullable', 'string', 'max:10', 'in:USD,NIO'],
            'amount_received' => ['required_with:change', 'integer', 'min:0'],
            'change' => ['required_with:amount_received', 'integer', 'min:0'],
        ];
    }
}
