<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    use ApiResponse;
    public function __construct(
        protected AuthService $authService
    ) {}

    // Register
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $this->authService->register($request->validated());

            return $this->successResponse($data, 'User registered successfully', 201);
        } catch (Exception $e) {
            Log::error('Registration Error: ' . $e->getMessage());
            return $this->errorResponse('Registration failed. Please try again later.', 500);
        }
    }


    // Login
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $data = $this->authService->login($request->validated());

            return $this->successResponse($data, 'Login successful');
        } catch (Exception $e) {
            Log::error('Login Error: ' . $e->getMessage());
            return $this->errorResponse('Login failed. Please try again later.', 500);
        }
    }

    // Logout
    public function logout(): JsonResponse
    {
        try {
            $this->authService->logout(auth()->user());

            return $this->successResponse([], 'Successfully logged out and token revoked.');
        } catch (Exception $e) {
            Log::error('Logout Error: ' . $e->getMessage());
            return $this->errorResponse('Logout failed. Please try again later.', 500);
        }
    }
}
