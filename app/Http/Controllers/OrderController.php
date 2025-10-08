<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perPage = request()->query('per_page', 50);
        return OrderResource::collection(Order::paginate($perPage));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $order = Order::create($data);

        $this->syncOrderProducts($order, $request->input('products', []));

        $order->load(['invoice', 'products']);

        return new OrderResource($order);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return new OrderResource($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        $data = $request->validated();

        // Si vienen productos, sincronizarlos primero para que los totales estén correctos antes de generar factura.
        if ($request->has('products')) {
            $this->syncOrderProducts($order, $request->input('products', []));
        }

        // Actualizar el resto de campos (incluye status)
        $order->update($data);

        $order->load(['invoice', 'products']);

        return new OrderResource($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['message' => 'Orden eliminada correctamente.']);
    }

    /**
     * Sincroniza los productos de una orden con la tabla pivote.
     *
     * @param \App\Models\Order $order
     * @param array $products
     * @return void
     */
    private function syncOrderProducts(Order $order, array $products)
    {
        $pivotData = [];
        foreach ($products as $item) {
            $pivotData[$item['product_id']] = [
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['total'],
            ];
        }
        // Si la orden ya existe, sincroniza; si es nueva, adjunta
        if ($order->exists) {
            $order->products()->sync($pivotData);
        } else {
            $order->products()->attach($pivotData);
        }
    }
}
