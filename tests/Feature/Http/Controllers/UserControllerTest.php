<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
        // Crear permisos si no existen
        $permisos = [
            'Ver Usuarios',
            'Crear Usuarios',
            'Actualizar Usuarios',
            'Eliminar Usuarios'
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'sanctum',
                'module' => 'Usuario'
            ]);
        }
        // Crear el rol Administrador y asignarle permisos
        $rolAdmin = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'sanctum',
        ]);
        $rolAdmin->givePermissionTo($permisos);

        // Crea un usuario y autentícalo
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'phone' => '123456789'
        ]);
        $user->givePermissionTo($permisos);
        $this->actingAs($user, 'sanctum');
    }

    /**
     * Test para listar usuarios.
     */
    public function test_can_list_users()
    {
        User::factory()->count(3)->create();
        $response = $this->getJson('/api/users');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email', 'phone']
                ]
            ]);
    }

    /**
     * Test para mostrar un usuario específico.
     */
    public function test_can_show_user()
    {
        $user = User::factory()->create();
        $response = $this->getJson("/api/users/{$user->id}");
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone
            ]);
    }

    /**
     * Test para crear un nuevo usuario.
     */
    public function test_can_create_user()
    {
        $data = [
            'name' => 'Nuevo Usuario',
            'email' => 'nuevo@example.com',
            'password' => 'password',
            'phone' => '123456789',
            'roles' => ['Administrador']
        ];
        $response = $this->postJson('/api/users', $data);
        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Nuevo Usuario',
                'email' => 'nuevo@example.com',
                'phone' => '123456789'
            ]);
    }

    /**
     * Test para actualizar un usuario.
     */
    public function test_can_update_user()
    {
        $user = User::factory()->create();
        $data = [
            'name' => 'Usuario Actualizado',
            'email' => 'actualizado@example.com',
            'phone' => '987654321',
            'roles' => ['Administrador']
        ];
        $response = $this->putJson("/api/users/{$user->id}", $data);
        $response->assertStatus(200)
        ->assertJsonPath('data.roles.0.name', 'Administrador')
            ->assertJsonFragment([
                'id' => $user->id,
                'name' => 'Usuario Actualizado',
                'email' => 'actualizado@example.com',
                'phone' => '987654321'
            ]);
    }

    /**
     * Test para eliminar un usuario.
     */
    public function test_can_delete_user()
    {
        $user = User::factory()->create();
        $response = $this->deleteJson("/api/users/{$user->id}");
        $response->assertStatus(200)
            ->assertJsonFragment(['message' => 'Usuario eliminado correctamente']);
        $user->refresh();
        $this->assertNotNull($user->deleted_at);
    }
}
