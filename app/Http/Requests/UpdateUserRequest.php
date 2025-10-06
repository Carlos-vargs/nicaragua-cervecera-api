<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize(): bool
  {
    return $this->user()?->can('Actualizar Usuarios');
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
   */
  public function rules(): array
  {
    $userId = $this->route('user')?->id ?? null;
    return [
      'name' => ['sometimes', 'string', 'max:255'],
      'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $userId],
      'password' => ['sometimes', 'string', 'min:8'],
      'phone' => ['nullable', 'string', 'max:20'],
      'roles' => ['required', 'array'],
      'roles.*' => ['string', 'exists:roles,name'],
    ];
  }
}
