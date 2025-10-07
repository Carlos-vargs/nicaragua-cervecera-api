<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\TableCodeFormat;

class UpdateTableRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    return $this->user()?->can('Actualizar Mesas');
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
   */
  public function rules(): array
  {
    return [
      'state' => ['sometimes', 'in:Disponible,Ocupada,Reservada'],
      'code' => ['sometimes', 'string', 'max:255', 'unique:tables,code,' . $this->table->id, new TableCodeFormat()],
    ];
  }
}
