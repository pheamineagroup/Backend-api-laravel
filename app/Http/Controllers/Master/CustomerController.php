<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        try {

            $query = Customer::query();

            // Search
            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('phone', 'like', '%' . $request->search . '%');
            }

            $customers = $query
                ->latest()
                ->paginate($request->get('per_page', 10));

            return response()->json([
                'success' => true,
                'message' => 'Customers retrieved successfully.',
                'data' => $customers
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customers.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Store a newly created customer.
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'phone'   => 'nullable|string|max:20|unique:customers,phone',
                'address' => 'nullable|string|max:500',
            ]);

            $customer = Customer::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Customer created successfully.',
                'data' => $customer
            ], 201);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to create customer.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Display the specified customer.
     */
    public function show(string $id)
    {
        try {

            $customer = Customer::with('sales')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $customer
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Customer not found.'
            ], 404);

        }
    }

    /**
     * Update the specified customer.
     */
    public function update(Request $request, string $id)
    {
        try {

            $customer = Customer::findOrFail($id);

            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'phone'   => 'nullable|string|max:20|unique:customers,phone,' . $customer->id,
                'address' => 'nullable|string|max:500',
            ]);

            $customer->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Customer updated successfully.',
                'data' => $customer
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to update customer.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    /**
     * Remove the specified customer.
     */
    public function destroy(string $id)
    {
        try {

            $customer = Customer::findOrFail($id);

            // Prevent delete if customer has sales
            if ($customer->sales()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer cannot be deleted because sales records exist.'
                ], 400);
            }

            $customer->delete();

            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully.'
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete customer.',
                'error' => $e->getMessage()
            ], 500);

        }
    }
}