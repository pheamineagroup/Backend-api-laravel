<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Sale;
use Illuminate\Http\JsonResponse;

class SaleController extends Controller
{
    /**
     * =========================
     * 📊 LIST ALL SALES
     * =========================
     */
    public function index(): JsonResponse
    {
        $sales = Sale::with([
            'customer',
            'user',
            'details.product',
            'payment'
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $sales
        ]);
    }

    /**
     * =========================
     * 🔍 SHOW SINGLE SALE
     * =========================
     */
    public function show(Sale $sale): JsonResponse
    {
        $sale->load([
            'customer',
            'user',
            'details.product',
            'payment'
        ]);

        return response()->json([
            'success' => true,
            'data' => $sale
        ]);
    }

    /**
     * =========================
     * ✏️ UPDATE SALE (STATUS ONLY)
     * =========================
     */
    public function update(Request $request, Sale $sale): JsonResponse
    {
        $request->validate([
            'status' => 'in:pending,completed,cancelled,refunded'
        ]);

        $sale->update([
            'status' => $request->status ?? $sale->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sale updated successfully',
            'data' => $sale
        ]);
    }

    /**
     * =========================
     * 🗑 DELETE SALE (SAFE REMOVE)
     * =========================
     */
    public function destroy(Sale $sale): JsonResponse
    {
        try {

            // =========================
            // 1. DELETE DETAILS
            // =========================
            $sale->details()->delete();

            // =========================
            // 2. DELETE PAYMENT
            // =========================
            if ($sale->payment) {
                $sale->payment()->delete();
            }

            // =========================
            // 3. DELETE SALE
            // =========================
            $sale->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sale deleted successfully'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}