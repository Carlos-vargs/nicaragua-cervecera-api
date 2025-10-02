<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\Auth\CreateRoleRequest;
use App\Http\Requests\Auth\CreatePermissionRequest;
use App\Http\Requests\Auth\AssignRoleToUserRequest;
use App\Http\Requests\Auth\AssignPermissionToRoleRequest;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
  use AuthorizesRequests;
  /**
   * Crea un nuevo rol.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function createRole(CreateRoleRequest $request)
  {
    $role = Role::create(['name' => $request->name, 'color_badge' => $request->color_badge]);

    return response()->json(['role' => $role], 201);
  }

  /**
   * Crea un nuevo permiso.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function createPermission(CreatePermissionRequest $request)
  {
    $permission = Permission::create([
      'name' => $request->name,
      'module' => $request->module,
    ]);

    return response()->json(['permission' => $permission], 201);
  }

  /**
   * Asigna un rol a un usuario.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function assignRoleToUser(AssignRoleToUserRequest $request)
  {
    $user = User::find($request->user_id);
    $user->assignRole($request->role);

    return response()->json(['message' => 'Role assigned successfully']);
  }

  /**
   * Asigna un permiso a un rol.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function assignPermissionToRole(AssignPermissionToRoleRequest $request)
  {
    $role = Role::findByName($request->role);
    $role->givePermissionTo($request->permission);

    return response()->json(['message' => 'Permission assigned to role successfully']);
  }

  /**
   * Asigna un permiso directamente a un usuario.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function assignPermissionToUser(AssignPermissionToRoleRequest $request)
  {
    $user = User::find($request->user_id);
    $user->givePermissionTo($request->permission);

    return response()->json(['message' => 'Permission assigned to user successfully']);
  }

  /**
   * Remueve un rol de un usuario.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function removeRoleFromUser(AssignRoleToUserRequest $request)
  {
    $user = User::find($request->user_id);
    $user->removeRole($request->role);

    return response()->json(['message' => 'Role removed from user successfully']);
  }

  /**
   * Remueve un permiso de un rol.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function removePermissionFromRole(AssignPermissionToRoleRequest $request)
  {
    $role = Role::findByName($request->role);
    $role->revokePermissionTo($request->permission);

    return response()->json(['message' => 'Permission removed from role successfully']);
  }

  /**
   * Remueve un permiso directamente de un usuario.
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function removePermissionFromUser(AssignPermissionToRoleRequest $request)
  {
    $user = User::find($request->user_id);
    $user->revokePermissionTo($request->permission);

    return response()->json(['message' => 'Permission removed from user successfully']);
  }

  /**
   * Retorna todos los roles disponibles (solo admin).
   * @param \Illuminate\Http\Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function availableRoles(Request $request)
  {
    if (!$request->user()->hasRole('Administrador')) {
      return response()->json(['message' => 'Forbidden'], 403);
    }
    $roles = Role::all(['id', 'name', 'guard_name']);
    return response()->json($roles);
  }

  /**
   * Retorna todos los permisos disponibles (solo admin).
   * @param \Illuminate\Http\Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function availablePermissions(Request $request)
  {
    if (!$request->user()->hasRole('Administrador')) {
      return response()->json(['message' => 'Forbidden'], 403);
    }
    $permissions = Permission::all(['id', 'name', 'guard_name']);
    return response()->json($permissions);
  }
}
