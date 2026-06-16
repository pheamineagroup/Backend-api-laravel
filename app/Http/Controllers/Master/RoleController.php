<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    /**
     * GET ALL ROLES
     */
    public function index()
    {
        try {

            return response()->json([
                'success' => true,
                'data' => Role::latest()->get()
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * CREATE ROLE
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:100|unique:roles,code',
                'status' => 'nullable|boolean',
            ]);

            $role = Role::create([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'status' => $validated['status'] ?? true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Role created successfully',
                'data' => $role
            ], 201);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to create role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * SHOW ROLE
     */
    public function show(string $id)
    {
        try {

            $role = Role::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $role
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Role not found'
            ], 404);
        }
    }

    /**
     * UPDATE ROLE
     */
    public function update(Request $request, string $id)
    {
        try {

            $role = Role::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:100|unique:roles,code,' . $role->id,
                'status' => 'nullable|boolean',
            ]);

            $role->update([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'status' => $validated['status'] ?? $role->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Role updated successfully',
                'data' => $role
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to update role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE ROLE
     */
    public function destroy(string $id)
    {
        try {

            $role = Role::findOrFail($id);

            $role->delete();

            return response()->json([
                'success' => true,
                'message' => 'Role deleted successfully'
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete role',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}