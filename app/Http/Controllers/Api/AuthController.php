<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Buat token untuk user yang baru register
        $token = $user->createToken('mobile-app')->plainTextToken;

        $payload = [
            'user' => new UserResource($user),
            'token' => $token
        ];
        return $this->successResponse($payload, 'Registrasi Berhasil', 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Cek email dan password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->errorResponse('Email atau pasword salah', 401);
        }

        // Hapus token lama jika Anda ingin device sebelumnya ter-logout (Opsional)
        $user->tokens()->delete();

        // Buat token baru
        $token = $user->createToken('mobile-app')->plainTextToken;

        $payload = [
            'user' => new UserResource($user),
            'token' => $token
        ];
        return $this->successResponse($payload, 'Login Berhasil', 200);
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan untuk request ini
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse([], 'Logout Berhasil', 200);
    }
}
