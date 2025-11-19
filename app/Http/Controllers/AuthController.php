<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            // Redirect based on user role
            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->intended('/');
        }
        return view('login');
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
            
            // If user is admin, always redirect to admin dashboard
            if ($user->is_admin) {
                return redirect()->route('admin.dashboard');
            }
            
            // Check for intended URL in session for regular users
            $redirect = session('url.intended', '/');
            
            // If checkout was the intended destination
            if (session('checkout_intended')) {
                session()->forget('checkout_intended');
                return redirect()->route('checkout');
            }
            
            return redirect($redirect);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Email atau password tidak valid.',
            ]);
    }

    public function logout(Request $request)
    {
        $wasAdmin = Auth::user()->is_admin;
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirect admin to login, regular users to home
        if ($wasAdmin) {
            return redirect()->route('login')->with('success', 'You have been logged out successfully.');
        }
        
        return redirect('/');
    }
}