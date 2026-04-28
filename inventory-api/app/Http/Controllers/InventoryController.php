<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return response()->json(
            Inventory::with(['product', 'user'])->latest()->paginate(15)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'type'       => 'required|in:in,out,adjustment',
            'notes'      => 'nullable|string',
        ]);

        $inventory = Inventory::create([
            'product_id' => $request->product_id,
            'user_id'    => $request->user()->id,
            'quantity'   => $request->quantity,
            'type'       => $request->type,
            'notes'      => $request->notes,
        ]);

        return response()->json([
            'message' => 'Inventory record created.',
            'data'    => $inventory->load(['product', 'user']),
        ], 201);
    }

    public function show(Inventory $inventory)
    {
        return response()->json($inventory->load(['product', 'user']));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'product_id' => 'sometimes|required|exists:products,id',
            'quantity'   => 'sometimes|required|integer|min:1',
            'type'       => 'sometimes|required|in:in,out,adjustment',
            'notes'      => 'nullable|string',
        ]);

        $inventory->update($request->only(['product_id', 'quantity', 'type', 'notes']));

        return response()->json([
            'message' => 'Inventory updated.',
            'data'    => $inventory->load(['product', 'user']),
        ]);
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return response()->json(['message' => 'Inventory record deleted.']);
    }

    public function stockSummary()
    {
        $summary = Inventory::selectRaw('
            product_id,
            SUM(CASE WHEN type = "in" THEN quantity ELSE 0 END) as total_in,
            SUM(CASE WHEN type = "out" THEN quantity ELSE 0 END) as total_out,
            SUM(CASE WHEN type = "in" THEN quantity
                     WHEN type = "out" THEN -quantity
                     ELSE 0 END) as current_stock
        ')
        ->with('product:id,name,sku')
        ->groupBy('product_id')
        ->get();

        return response()->json(['data' => $summary]);
    }
}