<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

       if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    $user = Auth::user();

    $token = $user->createToken('perpusku-token')->plainTextToken;

    $request->session()->put('api_token', $token);

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('anggota.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function apiLogin(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (!Auth::attempt($credentials)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah',
            'data' => null,
        ], 401);
    }

    $user = Auth::user();

    $token = $user->createToken('perpusku-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login API berhasil',
        'data' => [
            'user' => $user,
            'token' => $token,
        ],
    ]);
}
}
