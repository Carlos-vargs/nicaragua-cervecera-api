<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class WaiterSeeder extends Seeder
{
  public function run()
  {
    // Permisos que puede tener el mesero (nombres según AdminSeeder)
    $permissions = [
      'Ver Ordenes',
      'Crear Ordenes',
      'Actualizar Ordenes',
      'Eliminar Ordenes',
      'Ver Facturas',
      'Crear Facturas',
      'Actualizar Facturas',
      'Eliminar Facturas',
      'Ver Productos',
    ];

    // Crear rol mesero si no existe
    $waiterRole = Role::firstOrCreate([
      'name' => 'Mesero',
      'guard_name' => 'sanctum',
      'color_badge' => 'blue',
    ]);

    // Asignar permisos al rol mesero
    $waiterRole->syncPermissions($permissions);

    // Crear usuario mesero si no existe
    $waiter = User::firstOrCreate(
      ['email' => 'mesero@cervecera.com'],
      [
        'name' => 'Mesero',
        'password' => Hash::make('mesero123'),
      ]
    );
    $waiter->assignRole($waiterRole);
  }
}
