<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * =========================
     * 📊 API PRODUCT LIST
     * =========================
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('barcode', 'like', "%{$request->search}%");
            });
        }

        return response()->json([
            'success' => true,
            'data' => $query->latest()->paginate(10)
        ]);
    }

    /**
     * =========================
     * 🖥️ PRODUCT LIST (BLADE)
     * =========================
     */
    public function productList()
    {
        $products = Product::with('category')->latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * =========================
     * 🖥️ PRODUCT DETAIL (BLADE)
     * =========================
     */
    public function productShow($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    /**
     * =========================
     * ➕ STORE PRODUCT
     * =========================
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'name'        => 'required|string|max:255',
                'barcode'     => 'nullable|unique:products,barcode',
                'cost_price'  => 'required|numeric|min:0',
                'price'       => 'required|numeric|min:0',
                'qty'         => 'required|integer|min:0',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')
                    ->store('products', 'public');
            }

            $product = Product::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Product created',
                'data' => $product
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * =========================
     * 🔍 SHOW API
     * =========================
     */
    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => Product::with('category')->findOrFail($id)
        ]);
    }

    /**
     * =========================
     * ✏️ UPDATE PRODUCT
     * =========================
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'barcode'     => 'nullable|unique:products,barcode,' . $product->id,
            'cost_price'  => 'required|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'qty'         => 'required|integer|min:0',
            'image'       => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Updated',
            'data' => $product
        ]);
    }

    /**
     * =========================
     * 🗑️ DELETE PRODUCT
     * =========================
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted'
        ]);
    }
}