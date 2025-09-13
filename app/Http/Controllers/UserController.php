<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
  use AuthorizesRequests;
  /**
   * Listar todos los usuarios (no eliminados).
   */
  public function index()
  {
    return response()->json(User::all());
  }

  /**
   * Mostrar un usuario por modelo.
   */
  public function show(User $user)
  {
    return response()->json($user);
  }

  /**
   * Crear un usuario.
   */
  public function store(StoreUserRequest $request)
  {
    $data = $request->validated();
    $data['password'] = bcrypt($data['password']);
    $user = User::create($data);
    return response()->json($user, 201);
  }

  /**
   * Actualizar un usuario.
   */
  public function update(UpdateUserRequest $request, User $user)
  {
    $data = $request->validated();
    if (isset($data['password'])) {
      $data['password'] = bcrypt($data['password']);
    }
    $user->update($data);
    return response()->json($user);
  }

  /**
   * Eliminar (soft delete) un usuario.
   */
  public function destroy(User $user)
  {
    $user->delete();
    return response()->json(['message' => 'Usuario eliminado correctamente']);
  }
}
