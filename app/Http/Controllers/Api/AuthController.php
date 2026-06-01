<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use OpenApi\Attributes as OA;

class AuthController extends Controller
{


    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user'
        ]);

        return response()->json([
            'message' => 'User registered successfully',
            'data' => $user
        ], 201);
    }


    #[OA\Post(
        path: "/v1/login",
        summary: "Login user dan mendapatkan JWT token",
        tags: ["Authentication"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["email", "password"],
            properties: [
                new OA\Property(property: "email", type: "string", example: "admin@example.com"),
                new OA\Property(property: "password", type: "string", example: "admin123")
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: "Login berhasil",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "message", type: "string", example: "Login successful"),
                new OA\Property(property: "token", type: "string", example: "jwt_token_here")
            ]
        )
    )]
    #[OA\Response(response: 401, description: "Email atau password salah")]
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {

            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        $token = JWTAuth::claims([
            'email' => $user->email,
            'name' => $user->name,
            'role' => $user->role
        ])->fromUser($user);

        return response()->json([
            'message' => 'Login successful',
            'token' => $token
        ]);
    }

    #[OA\Get(
        path: "/v1/profile",
        summary: "Menampilkan profile user berdasarkan JWT token",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]]
    )]
    #[OA\Response(
        response: 200,
        description: "Profile berhasil ditampilkan",
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "message", type: "string", example: "Profile retrieved successfully"),
                new OA\Property(
                    property: "data",
                    type: "object",
                    properties: [
                        new OA\Property(property: "email", type: "string", example: "admin@example.com"),
                        new OA\Property(property: "name", type: "string", example: "Admin"),
                        new OA\Property(property: "role", type: "string", example: "admin")
                    ]
                )
            ]
        )
    )]
    #[OA\Response(response: 401, description: "Token tidak valid atau expired")]
    public function profile(Request $request)
    {
        try {

            $payload = $request->jwt_payload;

            return response()->json([
                'message' => 'Profile retrieved successfully',
                'data' => [
                    'email' => $payload->get('email'),
                    'name' => $payload->get('name'),
                    'role' => $payload->get('role')
                ]
            ]);
        } catch (JWTException $e) {

            return response()->json([
                'message' => 'Token is invalid or expired'
            ], 401);
        }
    }

    public function tokenCheck(Request $request)
    {
        $payload = $request->jwt_payload;

        return response()->json([
            'message' => 'Token valid',
            'user' => [
                'email' => $payload->get('email'),
                'name' => $payload->get('name')
            ]
        ]);
    }

    public function logout()
    {
        try {

            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'message' => 'User logged out successfully'
            ]);
        } catch (JWTException $e) {

            return response()->json([
                'message' => 'Failed to logout, token invalid'
            ], 500);
        }
    }
}
