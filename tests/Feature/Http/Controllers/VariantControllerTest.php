<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Models\User;
use App\Models\Variant;
use Spatie\Permission\Models\Permission;
use Laravel\Sanctum\Sanctum;

class VariantControllerTest extends TestCase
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
            'Ver Productos',
            'Crear Productos',
            'Actualizar Productos',
            'Eliminar Productos'
        ];
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'sanctum',
                'module' => 'Producto'
            ]);
        }

        // Crea un usuario y autentícalo con los campos requeridos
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
     * Test para listar variantes.
     */
    public function test_can_list_variants()
    {
        Variant::factory()->count(3)->create();
        $response = $this->getJson('/api/variants');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'price_modifier', 'currency']
                ]
            ]);
    }

    /**
     * Test para mostrar una variante específica.
     */
    public function test_can_show_variant()
    {
        $variant = Variant::factory()->create();
        $response = $this->getJson("/api/variants/{$variant->id}");
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $variant->id,
                'name' => $variant->name,
                'price_modifier' => $variant->price_modifier,
                'currency' => $variant->currency
            ]);
    }

    /**
     * Test para crear una nueva variante.
     */
    public function test_can_create_variant()
    {
        $variant = Variant::factory()->make();
        $response = $this->postJson('/api/variants', $variant->toArray());
        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => $variant->name,
                'price_modifier' => $variant->price_modifier,
                'currency' => $variant->currency
            ]);
    }

    /**
     * Test para actualizar una variante existente.
     */
    public function test_can_update_variante()
    {
        $variant = Variant::factory()->create();
        $data = [
            'name' => 'Extra de queso',
            'price_modifier' => 60.00,
            'currency' => 'NIO'
        ];
        $response = $this->putJson("/api/variants/{$variant->id}", $data);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Extra de queso',
                'price_modifier' => '60.00',
                'currency' => 'NIO'
            ]);
    }

    /**
     * Test para eliminar una variante.
     */
    public function test_can_delete_variante()
    {
        $variant = Variant::factory()->create();
        $response = $this->deleteJson("/api/variants/{$variant->id}");
        $response->assertStatus(200);
        $this->assertSoftDeleted('variants', ['id' => $variant->id]);
    }
}
