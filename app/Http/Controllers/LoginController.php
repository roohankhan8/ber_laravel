<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        try {
            // Validate the incoming request
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ]);

            // Find the user by username
            $user = User::where('username', $request->username)->first();

            // Check if user exists and password matches
            if ($user && $user->password === $request->password) {
                // Store user details in session
                Session::put('user', [
                    'firstname' => $user->firstname,
                    'lastname' => $user->lastname,
                    'userlevel' => $user->userlevel,
                    'username' => $user->username
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => route('dashboard') // Adjust to your dashboard route
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid username or password'
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
    public function logout(Request $request)
    {
        try {
            // Clear all session data
            Session::flush();

            // Invalidate the session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'message' => 'Logout successful',
                'redirect' => route('login')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during logout: ' . $e->getMessage()
            ], 500);
        }
    }
}