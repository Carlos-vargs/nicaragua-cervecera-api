<?php

namespace App\Http\Requests;

use App\Rules\ValidDiscountValue;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('Actualizar Productos');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'numeric', 'min:0'],
            'type' => ['sometimes', 'string', 'max:255'],
            'currency' => ['sometimes', 'string', 'in:NIO,USD'],
            'discount_type' => [
                'nullable',
                'string',
                'in:percentage,fixed',
                'required_with:discount_value',
            ],
            'discount_value' => [
                'nullable',
                'numeric',
                'min:0',
                'required_with:discount_type',
                new ValidDiscountValue(),
            ],
            'files' => ['sometimes', 'array'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'variants' => ['sometimes', 'array'],
            // 'variants.*' => ['integer', 'exists:variants,id'],
        ];
    }
}
