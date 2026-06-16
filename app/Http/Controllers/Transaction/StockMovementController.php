<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Models\StockMovement;
use App\Models\Product;

class StockMovementController extends Controller
{
    /**
     * =========================
     * 📊 LIST ALL STOCK MOVEMENTS
     * =========================
     */
    public function index(): JsonResponse
    {
        $movements = StockMovement::with('product')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $movements
        ]);
    }

    /**
     * =========================
     * ➕ CREATE STOCK MOVEMENT
     * =========================
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:in,out,adjustment',
            'qty'        => 'required|integer|min:1',
            'cost_price' => 'nullable|numeric|min:0',
            'reference_type' => 'nullable|string',
            'reference_id'   => 'nullable|integer',
            'note'       => 'nullable|string',
            'created_by' => 'nullable|integer',
        ]);

        $product = Product::findOrFail($request->product_id);

        // =========================
        // OPTIONAL: UPDATE PRODUCT STOCK
        // =========================
        if ($request->type === 'in') {
            $product->qty += $request->qty;
        }

        if ($request->type === 'out') {
            if ($product->qty < $request->qty) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock'
                ], 400);
            }
            $product->qty -= $request->qty;
        }

        $product->save();

        // =========================
        // CREATE STOCK MOVEMENT LOG
        // =========================
        $movement = StockMovement::create([
            'product_id' => $request->product_id,
            'type' => $request->type,
            'qty'  => $request->qty,
            'cost_price' => $request->cost_price,
            'reference_type' => $request->reference_type,
            'reference_id'   => $request->reference_id,
            'note' => $request->note,
            'created_by' => $request->created_by,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Stock movement created successfully',
            'data' => $movement->load('product')
        ]);
    }

    /**
     * =========================
     * 🔍 SHOW SINGLE MOVEMENT
     * =========================
     */
    public function show(StockMovement $stockMovement): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $stockMovement->load('product')
        ]);
    }

    /**
     * =========================
     * ✏️ UPDATE MOVEMENT (SAFE)
     * =========================
     */
    public function update(Request $request, StockMovement $stockMovement): JsonResponse
    {
        $request->validate([
            'type'       => 'in:in,out,adjustment',
            'qty'        => 'integer|min:1',
            'cost_price' => 'nullable|numeric|min:0',
            'note'       => 'nullable|string',
        ]);

        $stockMovement->update([
            'type' => $request->type ?? $stockMovement->type,
            'qty'  => $request->qty ?? $stockMovement->qty,
            'cost_price' => $request->cost_price ?? $stockMovement->cost_price,
            'note' => $request->note ?? $stockMovement->note,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Stock movement updated successfully',
            'data' => $stockMovement->load('product')
        ]);
    }

    /**
     * =========================
     * 🗑 DELETE MOVEMENT
     * =========================
     */
    public function destroy(StockMovement $stockMovement): JsonResponse
    {
        $stockMovement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Stock movement deleted successfully'
        ]);
    }
}