<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TableCodeFormat implements ValidationRule
{
  /**
   * Run the validation rule.
   *
   * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
   */
  public function validate(string $attribute, mixed $value, Closure $fail): void
  {
    if (!preg_match('/^T\d{3}$/', $value)) {
      $fail('El formato del código de la mesa es inválido. Debe empezar con T seguido de exactamente 3 dígitos, por ejemplo: T001.');
    }
  }
}
