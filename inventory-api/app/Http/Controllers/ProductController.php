<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(
            Product::with(['category', 'supplier'])->paginate(10)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|unique:products',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $product = Product::create($request->all());

        return response()->json([
            'message' => 'Product created.',
            'data'    => $product->load(['category', 'supplier']),
        ], 201);
    }

    public function show(Product $product)
    {
        return response()->json($product->load(['category', 'supplier', 'inventories']));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'sku'         => 'sometimes|required|string|unique:products,sku,' . $product->id,
            'description' => 'nullable|string',
            'price'       => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'supplier_id' => 'sometimes|required|exists:suppliers,id',
        ]);

        $product->update($request->all());

        return response()->json([
            'message' => 'Product updated.',
            'data'    => $product->load(['category', 'supplier']),
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(['message' => 'Product deleted.']);
    }
}