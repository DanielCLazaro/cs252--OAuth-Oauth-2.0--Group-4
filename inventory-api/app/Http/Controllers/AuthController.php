<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user and return OAuth2 access token.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        $tokenResult = $user->createToken('Personal Access Token');
        $token       = $tokenResult->accessToken;

        return response()->json([
            'message'      => 'User registered successfully.',
            'token_type'   => 'Bearer',
            'access_token' => $token,
            'user'         => $user,
        ], 201);
    }

    /**
     * Login using OAuth2 Password Grant and return access token.
     */
public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    if (!Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        return response()->json([
            'message' => 'Invalid credentials.',
        ], 401);
    }

    $user        = Auth::user();
    $tokenResult = $user->createToken('Personal Access Token');
    $token       = $tokenResult->accessToken;

    return response()->json([
        'message'      => 'Login successful.',
        'token_type'   => 'Bearer',
        'access_token' => $token,
        'user'         => $user,
    ]);
}

    /**
     * Get authenticated user profile.
     */
    public function profile(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    /**
     * Logout - revoke the current access token.
     */
    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return response()->json([
            'message' => 'Successfully logged out. Token revoked.',
        ]);
    }
}