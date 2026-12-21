<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLogin(Request $request)
    {
        return view('auth.login');
    }

    // Proses login web
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);


        if (Auth::attempt($credentials)) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Email atau password salah.'], 401);
            }

            return back()->withErrors(['email' => 'Email atau password salah.']);
        }
        
        $request->session()->regenerate();
        $user = Auth::user();

        $redirectTo = match ($user->role){
            'admin_resto' => route('dashboard'),
            'customer' => route('home'),
            default => route('home'),
        };
        
        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Berhasil login!',
                'user' => $user,
                'redirect_to' => $redirectTo,
            ]);
        }

        return redirect()->intended($redirectTo)->with('success', 'Berhasil login!');
    }

    // Proses logoutgit
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Berhasil logout.']);
        }
        
        return redirect('/login');
    }
}