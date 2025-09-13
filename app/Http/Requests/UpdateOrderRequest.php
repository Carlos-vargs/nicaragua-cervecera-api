<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('Actualizar Ordenes');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['sometimes', 'exists:users,id'],
            'table_id' => ['sometimes', 'exists:tables,id'],
            'status' => ['sometimes', 'in:Pendiente,Procesando,Completado,Facturado,Cancelado'],
            'notes' => ['nullable', 'string'],
            'products' => ['sometimes', 'array'],
            'products.*.product_id' => ['required_with:products', 'exists:products,id'],
            'products.*.price' => ['required_with:products', 'numeric', 'min:0'],
            'products.*.quantity' => ['required_with:products', 'integer', 'min:1'],
            'products.*.total' => ['required_with:products', 'numeric', 'min:0'],
        ];
    }
}
