<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($credentials)) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Email atau password salah.'], 401);
            }

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $role = $this->normalizeRole($user->role);

        if (! in_array($role, ['admin_resto', 'pelanggan'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Role akun tidak valid.'], 403);
            }

            return redirect('/login')->withErrors([
                'email' => 'Role akun tidak valid',
            ]);
        }

        $redirectTo = match ($role) {
            'admin_resto' => route('dashboard'),
            'pelanggan' => route('pelanggan.home'),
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

    public function apiLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $role = $this->normalizeRole($user->role);

        if (! in_array($role, ['admin_resto', 'pelanggan'], true)) {
            return response()->json([
                'message' => 'Role akun tidak valid.',
            ], 403);
        }

        $tokenName = trim((string) (
            $credentials['device_name']
            ?? $request->header('X-Device-Name')
            ??'flutter-app'
        ));

        $token = $user->createToken($tokenName !== '' ? $tokenName : 'flutter-app')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil!',
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => [
                'id' => $user->id,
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
