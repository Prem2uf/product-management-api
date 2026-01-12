<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateSellerRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    /**
     * Admin login
     */
    public function login(LoginRequest $request)
    {
        try {
            $credentials = $request->validated();
            
            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            $user = Auth::user();
            
            if (!$user->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }

            $token = $user->createToken('admin-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                    ],
                    'access_token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new seller
     */
    public function createSeller(CreateSellerRequest $request)
    {
        try {
            $validatedData = $request->validated();
            
            $seller = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'mobile_no' => $validatedData['mobile_no'],
                'country' => $validatedData['country'],
                'state' => $validatedData['state'],
                'skills' => $validatedData['skills'],
                'role' => 'seller',
                'password' => Hash::make($validatedData['password']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Seller created successfully',
                'data' => [
                    'seller' => [
                        'id' => $seller->id,
                        'name' => $seller->name,
                        'email' => $seller->email,
                        'mobile_no' => $seller->mobile_no,
                        'country' => $seller->country,
                        'state' => $seller->state,
                        'skills' => $seller->skills,
                        'role' => $seller->role,
                        'created_at' => $seller->created_at,
                    ]
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create seller',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all sellers with pagination
     */
    public function listSellers(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 10);
            $page = $request->get('page', 1);

            $sellers = User::where('role', 'seller')
                ->select(['id', 'name', 'email', 'mobile_no', 'country', 'state', 'skills', 'created_at'])
                ->paginate($perPage, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'message' => 'Sellers retrieved successfully',
                'data' => [
                    'sellers' => $sellers->items(),
                    'pagination' => [
                        'current_page' => $sellers->currentPage(),
                        'per_page' => $sellers->perPage(),
                        'total' => $sellers->total(),
                        'last_page' => $sellers->lastPage(),
                        'from' => $sellers->firstItem(),
                        'to' => $sellers->lastItem(),
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve sellers',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}