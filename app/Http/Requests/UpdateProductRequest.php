<?php

namespace App\Http\Requests;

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
            'discount_type' => ['nullable', 'string', 'in:percentage,fixed'],
            'discount_value' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $discountType = $this->input('discount_type');
                    $price = $this->input('price');
                    // If price is not in the request, try to get it from the route model (for update)
                    if ($price === null) {
                        $product = $this->route()?->parameter('product');
                        $price = $product?->price ?? null;
                    }
                    if ($discountType === 'percentage' && $value > 100) {
                        $fail('The discount percentage may not be greater than 100.');
                    }
                    if ($discountType === 'fixed') {
                        if ($price === null) {
                            $fail('Product price is required to validate fixed discount.');
                        } elseif ($value > $price) {
                            $fail('The fixed discount may not be greater than the product price.');
                        }
                    }
                },
            ],
            'files' => ['sometimes', 'array'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ];
    }
}
