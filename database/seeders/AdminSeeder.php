<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // 1. Crear usuario Administrador
    $admin = User::create([
      'name' => 'Administrador',
      'email' => 'admin@cervecera.com',
      'password' => Hash::make('root'),
    ]);

    // 2. Crear rol Administrador
    $role = Role::create([
      'name' => 'Administrador',
      'guard_name' => 'sanctum',
      'color_badge' => 'red',
    ]);

    // 3. Permisos agrupados por módulo
    $modules = [
      'Factura' => [
        'Ver Facturas',
        'Crear Facturas',
        'Actualizar Facturas',
        'Eliminar Facturas'
      ],
      'Orden' => [
        'Ver Ordenes',
        'Crear Ordenes',
        'Actualizar Ordenes',
        'Eliminar Ordenes'
      ],
      'Producto' => [
        'Ver Productos',
        'Crear Productos',
        'Actualizar Productos',
        'Eliminar Productos'
      ],
      'Mesa' => [
        'Ver Mesas',
        'Crear Mesas',
        'Actualizar Mesas',
        'Eliminar Mesas'
      ],
      'Usuario' => [
        'Ver Usuarios',
        'Crear Usuarios',
        'Actualizar Usuarios',
        'Eliminar Usuarios'
      ],
    ];

    $permissions = [];
    foreach ($modules as $module => $perms) {
      foreach ($perms as $perm) {
        $permission = Permission::create([
          'name' => $perm,
          'module' => $module,
          'guard_name' => 'sanctum',
        ]);
        $permissions[] = $permission;
      }
    }

    // 4. Asignar todos los permisos al rol
    $role->syncPermissions($permissions);

    // 5. Asignar el rol al usuario
    $admin->assignRole($role);
  }
}
