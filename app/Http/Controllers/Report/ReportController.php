<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Payment;

class ReportController extends Controller
{
    /**
     * Dashboard Report
     */
    public function index()
    {
        try {

            return response()->json([
                'success' => true,
                'data' => [

                    'total_sales'       => Sale::sum('grand_total'),

                    'total_purchases'   => Purchase::sum('total_amount'),

                    'total_products'    => Product::count(),

                    'total_customers'   => Customer::count(),

                    'total_suppliers'   => Supplier::count(),

                    'total_payments'    => Payment::sum('amount'),

                ]
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ],500);

        }
    }

    /**
     * Sales Report
     */
    public function sales(Request $request)
    {
        try {

            $query = Sale::with(['customer','user']);

            if($request->filled('from')){
                $query->whereDate('created_at','>=',$request->from);
            }

            if($request->filled('to')){
                $query->whereDate('created_at','<=',$request->to);
            }

            return response()->json([
                'success'=>true,
                'data'=>$query->latest()->get()
            ]);

        } catch (\Throwable $e){

            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);

        }
    }

    /**
     * Purchase Report
     */
    public function purchases(Request $request)
    {
        try {

            $query = Purchase::with('supplier');

            if($request->filled('from')){
                $query->whereDate('purchase_date','>=',$request->from);
            }

            if($request->filled('to')){
                $query->whereDate('purchase_date','<=',$request->to);
            }

            return response()->json([
                'success'=>true,
                'data'=>$query->latest()->get()
            ]);

        } catch (\Throwable $e){

            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);

        }
    }

    /**
     * Stock Report
     */
    public function stocks()
    {
        try {

            $products = Product::with('category')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success'=>true,
                'data'=>$products
            ]);

        } catch (\Throwable $e){

            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);

        }
    }

    /**
     * Low Stock Report
     */
    public function lowStock()
    {
        try {

            $products = Product::where('qty','<=',5)
                ->orderBy('qty')
                ->get();

            return response()->json([
                'success'=>true,
                'data'=>$products
            ]);

        } catch (\Throwable $e){

            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);

        }
    }

    /**
     * Payment Report
     */
    public function payments()
    {
        try {

            return response()->json([
                'success'=>true,
                'data'=>Payment::latest()->get()
            ]);

        } catch (\Throwable $e){

            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);

        }
    }

    /**
     * Product Report
     */
    public function products()
    {
        return response()->json([
            'success'=>true,
            'data'=>Product::with('category')->get()
        ]);
    }

    /**
     * Customer Report
     */
    public function customers()
    {
        return response()->json([
            'success'=>true,
            'data'=>Customer::all()
        ]);
    }

    /**
     * Supplier Report
     */
    public function suppliers()
    {
        return response()->json([
            'success'=>true,
            'data'=>Supplier::all()
        ]);
    }
}