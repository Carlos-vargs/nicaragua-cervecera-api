<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidDiscountValue implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $discountType = request()->input('discount_type');
        $price = request()->input('price');

        if ($discountType === 'percentage' && $value > 100) {
            $fail(__('validation.discount_percentage_max'));
        }
        if ($discountType === 'fixed' && $value > $price) {
            $fail(__('validation.discount_fixed_max'));
        }
    }
}
