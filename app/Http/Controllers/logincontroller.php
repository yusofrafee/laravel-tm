<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Generate JWT Token
            $token = JWTAuth::fromUser(Auth::user());
            $request->session()->put('jwt_token', $token);

            $userType = Auth::user()->user_type;

            if ($userType == 1) {
                return redirect()->intended('/admin/dashboard');
            }
            elseif ($userType == 2) {
                return redirect()->intended('/hr/dashboard');
            }
            elseif ($userType == 3) {
                return redirect()->intended('/employees/dashboard');
            }

            return redirect()->intended('/dashboard'); // Fallback
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
