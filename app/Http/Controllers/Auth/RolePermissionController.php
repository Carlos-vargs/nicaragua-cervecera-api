<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionController extends Controller
{
  use AuthorizesRequests;
  /**
   * Crea un nuevo rol.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function createRole(Request $request)
  {
    $request->validate([
      'name' => 'required|string|unique:roles,name',
    ]);

    $role = Role::create(['name' => $request->name]);

    return response()->json(['role' => $role], 201);
  }

  /**
   * Crea un nuevo permiso.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function createPermission(Request $request)
  {
    $request->validate([
      'name' => 'required|string|unique:permissions,name',
    ]);

    $permission = Permission::create(['name' => $request->name]);

    return response()->json(['permission' => $permission], 201);
  }

  /**
   * Asigna un rol a un usuario.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function assignRoleToUser(Request $request)
  {
    $this->authorize('assign-role');

    $request->validate([
      'user_id' => 'required|exists:users,id',
      'role' => 'required|exists:roles,name',
    ]);

    $user = User::find($request->user_id);
    $user->assignRole($request->role);

    return response()->json(['message' => 'Role assigned successfully']);
  }

  /**
   * Asigna un permiso a un rol.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function assignPermissionToRole(Request $request)
  {
    $request->validate([
      'role' => 'required|exists:roles,name',
      'permission' => 'required|exists:permissions,name',
    ]);

    $role = Role::findByName($request->role);
    $role->givePermissionTo($request->permission);

    return response()->json(['message' => 'Permission assigned to role successfully']);
  }
}
