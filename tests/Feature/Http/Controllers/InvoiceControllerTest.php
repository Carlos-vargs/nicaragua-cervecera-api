<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class InvoiceControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $permisos = [
            'Ver Facturas',
            'Crear Facturas',
            'Actualizar Facturas',
            'Eliminar Facturas'
        ];
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'sanctum',
                'module' => 'Factura'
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
     * Test para listar facturas.
     */
    public function test_can_list_invoices()
    {
        Invoice::factory()->count(3)->create();
        $response = $this->getJson('/api/invoices');
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'subtotal', 'iva', 'total', 'payment_method', 'order_id', 'currency']
                ]
            ]);
    }

    /**
     * Test para mostrar una factura específica.
     */
    public function test_can_show_invoice()
    {
        $invoice = Invoice::factory()->create();
        $response = $this->getJson("/api/invoices/{$invoice->id}");
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $invoice->id,
                'subtotal' => $invoice->subtotal,
                'iva' => $invoice->iva,
                'total' => $invoice->total,
                'payment_method' => $invoice->payment_method,
                'order_id' => $invoice->order_id,
                'currency' => $invoice->currency
            ]);
    }

    /**
     * Test para crear una factura.
     */
    public function test_can_create_invoice()
    {
        $order = Order::factory()->create();
        $data = [
            'subtotal' => 100,
            'iva' => 15,
            'total' => 115,
            'payment_method' => 'efectivo',
            'order_id' => $order->id,
            'currency' => 'NIO'
        ];
        $response = $this->postJson('/api/invoices', $data);
        $response->assertStatus(201)
            ->assertJsonFragment([
                'subtotal' => 100,
                'iva' => 15,
                'total' => 115,
                'payment_method' => 'efectivo',
                'order_id' => $order->id,
                'currency' => 'NIO'
            ]);
    }

    /**
     * Test para actualizar una factura.
     */
    public function test_can_update_invoice()
    {
        $invoice = Invoice::factory()->create();
        $data = [
            'subtotal' => 200,
            'iva' => 30,
            'total' => 230,
            'payment_method' => 'tarjeta',
            'order_id' => $invoice->order_id,
            'currency' => 'USD'
        ];
        $response = $this->putJson("/api/invoices/{$invoice->id}", $data);
        $response->assertStatus(200)
            ->assertJsonFragment([
                'subtotal' => 200,
                'iva' => 30,
                'total' => 230,
                'payment_method' => 'tarjeta',
                'order_id' => $invoice->order_id,
                'currency' => 'USD'
            ]);
    }

    /**
     * Test para eliminar una factura.
     */
    public function test_can_delete_invoice()
    {
        $invoice = Invoice::factory()->create();
        $response = $this->deleteJson("/api/invoices/{$invoice->id}");
        $response->assertStatus(200);
        $this->assertSoftDeleted('invoices', ['id' => $invoice->id]);
    }
}
