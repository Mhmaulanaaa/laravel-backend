<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Users;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'password' => 'required'
        ]);

        $user = Users::where('nip', $request->nip)
            ->where('is_active', true)
            ->first();

        if (!$user) {

            return response()->json([
                'status' => 401,
                'message' => 'NIP tidak ditemukan'
            ], 401);
        }

        if (!Hash::check($request->password, $user->password)) {

            return response()->json([
                'status' => 401,
                'message' => 'Password salah'
            ], 401);
        }

        try {

            $token = JWTAuth::fromUser($user);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'message' => 'Gagal membuat token',
                'error' => $e->getMessage()
            ], 500);
        }

        $user->update([
            'last_login' => now()
        ]);



        return response()->json([
            'status' => 200,
            'message' => 'Login berhasil',
            'access_token' => $token,
            'expires_in' => config('jwt.ttl') * 60,
            'expires_at' => now()->addMinutes(config('jwt.ttl'))->toDateTimeString(),
            'user' => [
                'id' => $user->id,
                'nip' => $user->nip,
                'name' => $user->name
            ]
        ]);
    }

    public function me()
    {
        $user = JWTAuth::user();

        return response()->json([
            'status' => 200,
            'message' => 'Data pengguna berhasil diambil',
            'data' => [
                'id' => $user->id,
                'nip' => $user->nip,
                'name' => $user->name,
            ]
        ]);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'status' => 200,
            'message' => 'Logout berhasil'
        ]);
    }

    public function refresh()
    {
        $token = JWTAuth::refresh(JWTAuth::getToken());

        return response()->json([
            'status' => 200,
            'message' => 'Token berhasil diperbarui',
            'data' => [
                'access_token' => $token,
                'expires_in' => config('jwt.ttl') * 60,
            ]
        ]);
    }
}
