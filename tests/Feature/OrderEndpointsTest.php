<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Order;
use App\Models\User;
use App\Models\Table;
use App\Models\Product;

class OrderEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $permisos = [
            'Ver Ordenes',
            'Crear Ordenes',
            'Actualizar Ordenes',
            'Eliminar Ordenes'
        ];
        foreach ($permisos as $permiso) {
            \Spatie\Permission\Models\Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'sanctum',
                'module' => 'Orden'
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

    public function test_can_list_orders()
    {
        Order::factory()->count(3)->create();
        $response = $this->getJson('/api/orders');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'user' => ['id', 'name', 'email'],
                        'table' => ['id', 'number', 'state'],
                        'status',
                        'notes',
                        'created_at',
                        'updated_at'
                    ]
                ]
            ]);
    }

    public function test_can_show_order()
    {
        $order = Order::factory()->create();
        $response = $this->getJson("/api/orders/{$order->id}");
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $order->id,
                'status' => $order->status,
                'notes' => $order->notes
            ])
            ->assertJsonPath('data.user.id', $order->user_id)
            ->assertJsonPath('data.table.id', $order->table_id);
    }

    public function test_can_create_order()
    {
        $user = User::factory()->create();
        $table = Table::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'user_id' => $user->id,
            'table_id' => $table->id,
            'status' => 'Pendiente',
            'notes' => 'Nota de prueba',
            'products' => [
                [
                    'product_id' => $product->id,
                    'price' => 50.00,
                    'quantity' => 2,
                    'total' => 100.00
                ]
            ]
        ];
        $response = $this->postJson('/api/orders', $data);
        $response->assertStatus(201)
            ->assertJsonFragment([
                'status' => 'Pendiente',
                'notes' => 'Nota de prueba'
            ])
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonPath('data.table.id', $table->id);
    }

    public function test_can_update_order()
    {
        $order = Order::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'status' => 'Completado',
            'notes' => 'Actualizada',
            'products' => [
                [
                    'product_id' => $product->id,
                    'price' => 60.00,
                    'quantity' => 1,
                    'total' => 60.00
                ]
            ]
        ];
        $response = $this->putJson("/api/orders/{$order->id}", $data);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'status' => 'Completado',
                'notes' => 'Actualizada'
            ]);
    }

    public function test_can_delete_order()
    {
        $order = Order::factory()->create();
        $response = $this->deleteJson("/api/orders/{$order->id}");
        $response->assertStatus(200);
        $this->assertSoftDeleted('orders', ['id' => $order->id]);
    }
}
