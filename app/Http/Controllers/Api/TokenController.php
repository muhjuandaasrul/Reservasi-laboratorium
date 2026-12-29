<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class TokenController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // role dipaksa mahasiswa agar pendaftar tidak bisa menjadi admin
        $user = User::create([...$request->safe()->only(['name', 'email', 'password', 'nim']), 'role' => 'mahasiswa']);
        return $this->issue($user, 201);
    }
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }
        return $this->issue($user);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout berhasil.']);
    }
    public function me(Request $request) { return response()->json(['data' => $request->user()]); }
    private function issue(User $user, int $status = 200)
    {
        $token = $user->createToken('web')->plainTextToken;
        return response()->json(['token' => $token, 'data' => $user], $status);
    }
}
