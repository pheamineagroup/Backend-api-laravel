<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\Sale;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard
     */
    public function index()
    {
        try {

            // Count
            $totalUsers = User::count();
            $totalCategories = Category::count();
            $totalProducts = Product::count();
            $totalCustomers = Customer::count();
            $totalSuppliers = Supplier::count();

            // Purchase
            $totalPurchases = Purchase::count();
            $purchaseAmount = Purchase::sum('total_amount');

            // Sale
            $totalSales = Sale::count();
            $totalRevenue = Sale::sum('grand_total');

            // Stock Value
            $stockValue = Product::selectRaw("
                SUM(qty * cost_price) as total
            ")->value('total');

            // Low Stock
            $lowStock = Product::where('qty', '<=', 5)
                ->orderBy('qty')
                ->get();

            // Recent Sales
            $recentSales = Sale::with([
                    'customer',
                    'user'
                ])
                ->latest()
                ->take(10)
                ->get();

            // Monthly Sale Chart
            $monthlySales = Sale::selectRaw("
                    MONTH(created_at) as month,
                    SUM(grand_total) as total
                ")
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->orderBy('month')
                ->get();

            // Monthly Purchase Chart
            $monthlyPurchases = Purchase::selectRaw("
                    MONTH(created_at) as month,
                    SUM(total_amount) as total
                ")
                ->groupBy(DB::raw('MONTH(created_at)'))
                ->orderBy('month')
                ->get();

            return response()->json([

                'success' => true,

                'message' => 'Dashboard loaded successfully.',

                'data' => [

                    'summary' => [

                        'users' => $totalUsers,

                        'categories' => $totalCategories,

                        'products' => $totalProducts,

                        'customers' => $totalCustomers,

                        'suppliers' => $totalSuppliers,

                        'sales' => $totalSales,

                        'purchases' => $totalPurchases,

                        'revenue' => $totalRevenue,

                        'purchase_amount' => $purchaseAmount,

                        'stock_value' => $stockValue ?? 0,

                    ],

                    'low_stock' => $lowStock,

                    'recent_sales' => $recentSales,

                    'monthly_sales' => $monthlySales,

                    'monthly_purchases' => $monthlyPurchases

                ]

            ], 200);

        } catch (\Throwable $e) {

            return response()->json([

                'success' => false,

                'message' => 'Dashboard load failed.',

                'error' => $e->getMessage()

            ], 500);

        }
    }
}