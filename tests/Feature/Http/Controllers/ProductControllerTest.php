<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Product;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class ProductControllerTest extends TestCase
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
     * Test para listar productos.
     */
    public function test_can_list_products()
    {
        Product::factory()->count(3)->create();
        $response = $this->getJson('/api/products');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'description', 'price', 'stock', 'type', 'discount_type', 'discount_value']
                ]
            ]);
    }

    /**
     * Test para mostrar un producto específico.
     */
    public function test_can_show_product()
    {
        $product = Product::factory()->create([
            'discount_type' => 'percentage',
            'discount_value' => 10.00,
        ]);
        $response = $this->getJson("/api/products/{$product->id}");
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'type' => $product->type,
                'discount_type' => 'percentage',
                'discount_value' => '10.00',
            ]);
    }

    /**
     * Test para crear un nuevo producto.
     */
    public function test_can_create_product()
    {
        $data = [
            'name' => 'Cerveza Rubia',
            'description' => 'Cerveza clara y refrescante',
            'price' => 50.00,
            'stock' => 100.00,
            'type' => 'rubia',
            'discount_type' => 'fixed',
            'discount_value' => 5.00,
        ];
        $response = $this->postJson('/api/products', $data);
        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Cerveza Rubia',
                'description' => 'Cerveza clara y refrescante',
                'price' => '50.00',
                'stock' => '100.00',
                'type' => 'rubia',
                'discount_type' => 'amount',
                'discount_value' => '5.00',
            ]);
    }

    /**
     * Test para actualizar un producto existente.
     */
    public function test_can_update_product()
    {
        $product = Product::factory()->create();
        $data = [
            'name' => 'Cerveza Negra',
            'description' => 'Cerveza oscura y fuerte',
            'price' => 60.00,
            'stock' => 80.00,
            'type' => 'negra',
            'discount_type' => 'percentage',
            'discount_value' => 15.00,
        ];
        $response = $this->putJson("/api/products/{$product->id}", $data);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Cerveza Negra',
                'description' => 'Cerveza oscura y fuerte',
                'price' => '60.00',
                'stock' => '80.00',
                'type' => 'negra',
                'discount_type' => 'percentage',
                'discount_value' => '15.00',
            ]);
    }

    /**
     * Test para eliminar un producto.
     */
    public function test_can_delete_product()
    {
        $product = Product::factory()->create();
        $response = $this->deleteJson("/api/products/{$product->id}");
        $response->assertStatus(200);
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }
}
