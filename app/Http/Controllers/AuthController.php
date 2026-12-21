<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form login (web)
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login web (web - session)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $role = strtolower(trim((string) $user->role));


            // DISINI TANYA HANI, samain nilai role admin di db/seeder & rolemiddleware
            if ($role === 'admin_resto') {
                // TANYA HANI, di sini ganti /menus ke route homepage punya hani yg udah jadi
                return redirect()->intended('/menus')->with('success', 'Berhasil login sebagai Admin Resto!');
            }

            if ($role === 'pelanggan') {
                return redirect()->intended('/pelanggan/home')
                ->with('success', 'Berhasil login!');
            }

            // fallback kalo role di db ga dikenali
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors([
                'email' => 'Role akun tidak valid',
            ]);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Email atau password salah.',
            ]);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // API
    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $role = $this->normalizeRole($user->role);

        // samain nama role adminnya ke hani
        if (!in_array($role, ['admin_resto','pelanggan'], true)) {
            return response()->json([
                'message' => 'Role akun tidak valid.',
            ], 403);
        }

        // hapus token lama dg nama sama biar di postman ga numpuk
        $user->tokens()->where('name', 'postman')->delete();

        $token = $user->createToken('postman')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil!',
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => [
                'id'=> $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role,
            ],
        ], 200);
    }

    public function apiLogout(Request $request)
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Logout berhasil!',
        ], 200);
    }

    private function normalizeRole(mixed $role): string
    {
        return strtolower(trim((string) $role));
    }
}