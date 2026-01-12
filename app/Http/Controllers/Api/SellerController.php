<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    /**
     * Seller login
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
            
            if (!$user->isSeller()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Seller access required.'
                ], 403);
            }

            $token = $user->createToken('seller-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'mobile_no' => $user->mobile_no,
                        'country' => $user->country,
                        'state' => $user->state,
                        'skills' => $user->skills,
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
}