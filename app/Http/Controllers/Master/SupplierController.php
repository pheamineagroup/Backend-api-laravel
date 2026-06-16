<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers.
     */
    public function index(Request $request)
    {
        try {

            $query = Supplier::withCount('purchases');

            // Search
            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('phone', 'like', '%' . $request->search . '%');
            }

            $suppliers = $query
                ->latest()
                ->paginate($request->get('per_page', 10));

            return response()->json([
                'success' => true,
                'message' => 'Suppliers retrieved successfully.',
                'data' => $suppliers
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve suppliers.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Store a newly created supplier.
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'phone'   => 'nullable|string|max:20|unique:suppliers,phone',
                'address' => 'nullable|string|max:500',
            ]);

            $supplier = Supplier::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Supplier created successfully.',
                'data' => $supplier
            ], 201);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to create supplier.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Display the specified supplier.
     */
    public function show(string $id)
    {
        try {

            $supplier = Supplier::with('purchases.details.product')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $supplier
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Supplier not found.'
            ], 404);

        }
    }

    /**
     * Update the specified supplier.
     */
    public function update(Request $request, string $id)
    {
        try {

            $supplier = Supplier::findOrFail($id);

            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'phone'   => 'nullable|string|max:20|unique:suppliers,phone,' . $supplier->id,
                'address' => 'nullable|string|max:500',
            ]);

            $supplier->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Supplier updated successfully.',
                'data' => $supplier
            ], 200);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to update supplier.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Remove the specified supplier.
     */
    public function destroy(string $id)
    {
        try {

            $supplier = Supplier::findOrFail($id);

            // Prevent delete if supplier has purchases
            if ($supplier->purchases()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Supplier cannot be deleted because purchase records exist.'
                ], 400);
            }

            $supplier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Supplier deleted successfully.'
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete supplier.',
                'error' => $e->getMessage()
            ], 500);

        }
    }
}