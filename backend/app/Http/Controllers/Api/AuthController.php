<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json([
            'message' => 'Registration successful',
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            return response()->json([
                'message' => 'Invalid login credentials',
            ], 401);
            // 401 means Unauthorized.
        }

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json([
            'message' => 'Login successful',
            'user' => Auth::user(),
        ]);

    }

    public function me(Request $request)
    {
        if (! $request->user()) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        return response()->json([
            'user' => $request->user(),
        ]);
    }

    public function logout(Request $request)
    {
        if ($request->hasSession()) {
            Auth::guard('web')->logout();
            //         This tells Laravel:
            // Remove the user from the web authentication session.

            $request->session()->invalidate(); // Destroy the session

            $request->session()->regenerateToken(); // Create a new CSRF token
        }

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }
}

//               AuthController
//                     │
//        ┌────────────┼────────────┐
//        ↓            ↓            ↓
//  register         login         me         logout
//        │            │            │
//        ↓            ↓            ↓
// Check password   Who am I?    Remove session
//        │            │            │
//        ↓            ↓            ↓
// Create session   Return user   Logged out
