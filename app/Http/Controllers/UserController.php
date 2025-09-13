<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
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
   * Mostrar un usuario por ID.
   */
  public function show($id)
  {
    $user = User::findOrFail($id);
    return response()->json($user);
  }

  /**
   * Crear un usuario.
   */
  public function store(Request $request)
  {
    $this->authorize('create-user');

    $data = $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users',
      'password' => 'required|string|min:8',
      'phone' => 'nullable|string|max:20',
    ]);
    $data['password'] = bcrypt($data['password']);
    $user = User::create($data);
    return response()->json($user, 201);
  }

  /**
   * Actualizar un usuario.
   */
  public function update(Request $request, $id)
  {
    $user = User::findOrFail($id);
    $data = $request->validate([
      'name' => 'sometimes|string|max:255',
      'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
      'password' => 'sometimes|string|min:8',
      'phone' => 'nullable|string|max:20',
    ]);
    if (isset($data['password'])) {
      $data['password'] = bcrypt($data['password']);
    }
    $user->update($data);
    return response()->json($user);
  }

  /**
   * Eliminar (soft delete) un usuario.
   */
  public function destroy($id)
  {
    $user = User::findOrFail($id);
    $user->delete();
    return response()->json(['message' => 'Usuario eliminado correctamente']);
  }
}
