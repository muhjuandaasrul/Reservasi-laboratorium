<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // Role selalu mahasiswa; admin hanya dibuat lewat seeder.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim' => $request->nim,
            'password' => $request->password, // di-hash oleh cast 'hashed'
            'role' => 'mahasiswa',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Registrasi berhasil.', 'data' => $user], 201);
        }
        return redirect()->route('login')->with('status', 'Registrasi berhasil, silakan login.');
    }

    public function login(LoginRequest $request)
    {
        if (! Auth::attempt($request->only('email', 'password'))) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Email atau password salah.'], 401);
            }
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Login berhasil.', 'data' => Auth::user()]);
        }
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logout berhasil.']);
        }
        return redirect()->route('login');
    }

    public function me(Request $request)
    {
        return response()->json(['data' => $request->user()]);
    }
}
