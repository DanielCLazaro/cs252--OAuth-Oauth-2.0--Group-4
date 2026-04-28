<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return response()->json(Supplier::with('products')->paginate(10));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:suppliers',
            'phone'   => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $supplier = Supplier::create($request->all());

        return response()->json(['message' => 'Supplier created.', 'data' => $supplier], 201);
    }

    public function show(Supplier $supplier)
    {
        return response()->json($supplier->load('products'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'    => 'sometimes|required|string|max:255',
            'email'   => 'sometimes|required|email|unique:suppliers,email,' . $supplier->id,
            'phone'   => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $supplier->update($request->all());

        return response()->json(['message' => 'Supplier updated.', 'data' => $supplier]);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return response()->json(['message' => 'Supplier deleted.']);
    }
}