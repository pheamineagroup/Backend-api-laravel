<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Product;
use App\Models\StockMovement;

class PurchaseController extends Controller
{
    /**
     * =========================
     * 📊 LIST PURCHASES
     * =========================
     */
    public function index()
    {
        $purchases = Purchase::with([
            'supplier',
            'details.product'
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $purchases
        ]);
    }

    /**
     * =========================
     * ➕ CREATE PURCHASE (STOCK IN)
     * =========================
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'user_id'     => 'required|exists:users,id',
            'items'       => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.cost_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {

            $total = 0;

            // =========================
            // 1. CALCULATE TOTAL
            // =========================
            foreach ($request->items as $item) {

                $subtotal = $item['qty'] * $item['cost_price'];
                $total += $subtotal;
            }

            // =========================
            // 2. CREATE PURCHASE
            // =========================
            $purchase = Purchase::create([
                'invoice_no'   => 'PUR-' . time(),
                'supplier_id'  => $request->supplier_id,
                'user_id'      => $request->user_id,
                'total_amount' => $total,
                'status'       => 'completed',
            ]);

            // =========================
            // 3. DETAILS + STOCK IN
            // =========================
            foreach ($request->items as $item) {

                $product = Product::findOrFail($item['product_id']);

                $subtotal = $item['qty'] * $item['cost_price'];

                // Purchase Detail
                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id'  => $product->id,
                    'qty'         => $item['qty'],
                    'cost_price'  => $item['cost_price'],
                    'subtotal'    => $subtotal,
                ]);

                // =========================
                // UPDATE PRODUCT STOCK
                // =========================
                $product->qty += $item['qty'];
                $product->cost_price = $item['cost_price'];
                $product->save();

                // =========================
                // STOCK MOVEMENT (IN)
                // =========================
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'qty'  => $item['qty'],
                    'cost_price' => $item['cost_price'],
                    'reference_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'note' => 'Purchase Stock IN',
                    'created_by' => $request->user_id,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase created successfully',
                'data' => $purchase->load('details.product')
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =========================
     * 🔍 SHOW PURCHASE
     * =========================
     */
    public function show(Purchase $purchase)
    {
        return response()->json([
            'success' => true,
            'data' => $purchase->load([
                'supplier',
                'details.product'
            ])
        ]);
    }

    /**
     * =========================
     * ✏️ UPDATE PURCHASE
     * =========================
     */
    public function update(Request $request, Purchase $purchase)
    {
        $request->validate([
            'status' => 'in:pending,completed,cancelled'
        ]);

        $purchase->update([
            'status' => $request->status ?? $purchase->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Purchase updated successfully',
            'data' => $purchase
        ]);
    }

    /**
     * =========================
     * 🗑 DELETE PURCHASE
     * =========================
     */
    public function destroy(Purchase $purchase)
    {
        DB::beginTransaction();

        try {

            // rollback stock
            foreach ($purchase->details as $detail) {

                $product = Product::find($detail->product_id);

                if ($product) {
                    $product->qty -= $detail->qty;
                    $product->save();
                }
            }

            $purchase->details()->delete();
            $purchase->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Purchase deleted successfully'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}