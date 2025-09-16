<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Table;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class TableControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $permisos = [
            'Ver Mesas',
            'Crear Mesas',
            'Actualizar Mesas',
            'Eliminar Mesas'
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'sanctum',
                'module' => 'Mesa'
            ]);
        }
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
     * Test para listar mesas.
     */
    public function test_can_list_tables()
    {
        Table::factory()->count(3)->create();
        $response = $this->getJson('/api/tables');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'state', 'number']
                ]
            ]);
    }

    /**
     * Test para mostrar una mesa específica.
     */
    public function test_can_show_table()
    {
        $table = Table::factory()->create();
        $response = $this->getJson("/api/tables/{$table->id}");
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $table->id,
                'state' => $table->state,
                'number' => $table->number
            ]);
    }

    /**
     * Test para crear una mesa.
     */
    public function test_can_create_table()
    {
        $data = [
            'state' => 'Disponible',
            'number' => 10
        ];
        $response = $this->postJson('/api/tables', $data);
        $response->assertStatus(201)
            ->assertJsonFragment([
                'state' => 'Disponible',
                'number' => 10
            ]);
    }

    /**
     * Test para actualizar una mesa.
     */
    public function test_can_update_table()
    {
        $table = Table::factory()->create();
        $data = [
            'state' => 'Ocupada',
            'number' => 20
        ];
        $response = $this->putJson("/api/tables/{$table->id}", $data);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'state' => 'Ocupada',
                'number' => 20
            ]);
    }

    /**
     * Test para eliminar una mesa.
     */
    public function test_can_delete_table()
    {
        $table = Table::factory()->create();
        $response = $this->deleteJson("/api/tables/{$table->id}");
        $response->assertStatus(200);
        $this->assertSoftDeleted('tables', ['id' => $table->id]);
    }
}
