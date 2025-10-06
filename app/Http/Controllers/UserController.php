<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
  use AuthorizesRequests;

  /**
   * Listar todos los usuarios, con opción de búsqueda por query param 'search'.
   */
  public function index()
  {
    $search = request('search');

    $users = User::query()
      ->withTrashed()
      ->filter($search)
      ->get();

    return UserResource::collection($users);
  }

  /**
   * Mostrar un usuario por modelo.
   */
  public function show(User $user)
  {
    return new UserResource($user);
  }

  /**
   * Crear un usuario.
   */
  public function store(StoreUserRequest $request)
  {
    $data = $request->validated();

    $data['password'] = bcrypt($data['password']);

    $user = User::create($data);
    $user->assignRole($data['roles']);

    return (new UserResource($user))->response()->setStatusCode(201);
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
    $user->syncRoles($data['roles']);

    return new UserResource($user);
  }

  /**
   * Eliminar (soft delete) un usuario.
   */
  public function destroy(User $user)
  {
    $user->delete();
    return response()->json(['message' => 'Usuario eliminado correctamente']);
  }

  /**
   * Obtener la información del usuario autenticado.
   */
  public function me()
  {
    return new UserResource(auth()->user());
  }

  /**
   * Restaurar un usuario eliminado (soft delete).
   */
  public function restore(User $user)
  {
    if (!$user->trashed()) {
      return response()->json(['message' => 'El usuario no está eliminado.'], 400);
    }

    $user->restore();

    return new UserResource($user);
  }
}
