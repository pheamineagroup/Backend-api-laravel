<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * REGISTER + AUTO ROLE
     */
    public function register(Request $request)
    {
        try {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'status' => true,
            ]);

            // 🔥 AUTO ASSIGN DEFAULT ROLE (user)
            $role = Role::where('code', 'user')->first();

            if ($role) {
                $user->roles()->sync([$role->id]);
            }

            $token = JWTAuth::fromUser($user);

            return response()->json([
                'success' => true,
                'message' => 'Register Successfully',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user->load('roles'),
            ], 201);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Internal server error',
            ], 500);
        }
    }

    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        try {

            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Email or Password',
                ], 401);
            }

            $user = JWTAuth::user();

            if (!$user->status) {
                JWTAuth::invalidate(JWTAuth::getToken());

                return response()->json([
                    'success' => false,
                    'message' => 'Account Disabled',
                ], 403);
            }

            return response()->json([
                'success' => true,
                'message' => 'Login Successfully',
                'token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
                'user' => $user->load('roles'),
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Internal server error',
            ], 500);
        }
    }

    /**
     * PROFILE
     */
    public function profile()
    {
        return response()->json([
            'success' => true,
            'user' => JWTAuth::user()->load('roles'),
        ]);
    }

    /**
     * REFRESH TOKEN
     */
    public function refresh()
    {
        try {

            return response()->json([
                'success' => true,
                'token' => JWTAuth::refresh(),
                'token_type' => 'Bearer',
                'expires_in' => JWTAuth::factory()->getTTL() * 60,
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'Token refresh failed',
            ], 401);
        }
    }

    /**
     * LOGOUT
     */
    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'success' => true,
            'message' => 'Logout Successfully',
        ]);
    }
}