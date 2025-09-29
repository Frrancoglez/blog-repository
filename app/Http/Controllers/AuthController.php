<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validate = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|min:8|max:255'
        ]);

        $user = User::create([
            'name'     => $validate['name'],
            'email'    => $validate['email'],
            'password' => Hash::make($validate['password'])
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'User created successfully.',
            'data'    => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Invalid credentials.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'  => 'Success',
            'message' => 'Session created successfully.',
            'user'    => $user['email'],
            'token'   => $token
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Session not found.',
                'data'    => []
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Session successfully recovered.',
            'data'    => $user
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Session not found.',
                'data'    => []
            ], 404);
        }

        $user->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'Session closed successfully.'
        ]);
    }
}
