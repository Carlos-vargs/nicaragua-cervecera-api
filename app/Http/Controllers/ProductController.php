<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\StoreUploadRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index(Request $request)
	{
		$search = $request->query('search');
		$perPage = $request->query('per_page', 50);

		$products = Product::query()
			->filter($search)
			->with(['uploads', 'variants'])
			->paginate($perPage);

		return ProductResource::collection($products);
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(StoreProductRequest $request)
	{
		$product = Product::create($request->validated());

		// Sincronizar variantes si vienen en la solicitud (si es un arreglo vacío, se desasocian todas)
		if ($request->filled('variants')) {
			$product->variants()->sync($request->input('variants', []));
		}

		// Si hay archivos en la request, los vinculamos al producto usando UploadController
		if ($request->hasFile('files')) {
			$product->uploads()->sync($request->input('files', []));
		}

		return new ProductResource($product->load('uploads'));
	}

	/**
	 * Display the specified resource.
	 */
	public function show(Product $product)
	{
		$product->loadMissing(['uploads', 'variants']);
		return new ProductResource($product);
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(UpdateProductRequest $request, Product $product)
	{
		$product->update($request->validated());

		// Sincronizar variantes si vienen en la solicitud (si es un arreglo vacío, se desasocian todas)
		if ($request->filled('variants')) {
			$product->variants()->sync($request->input('variants', []));
		}

		// Si hay archivos en la request, los vinculamos al producto usando UploadController
		if ($request->hasFile('files')) {
			$product->uploads()->sync($request->input('files', []));
		}

		return new ProductResource($product->load(['uploads', 'variants']));
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(Product $product)
	{
		$product->delete();
		return response()->json(['message' => 'Producto eliminado correctamente.']);
	}
}
