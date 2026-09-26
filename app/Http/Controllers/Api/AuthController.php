<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'jobdesc' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'jobdesc' => $request->jobdesc,
            'phone' => $request->phone,
        ]);

        event(new Registered($user));

        $token = $user->createToken('auth_token')->accessToken;

        return response()->json([
            'status' => true,
            'message' => 'Registrasi berhasil. Silakan cek email untuk verifikasi.',
            'data' => [
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Kredensial tidak valid',
                'data' => null
            ], 401);
        }

        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'status' => false,
                'message' => 'Silakan verifikasi email Anda terlebih dahulu sebelum login.',
                'data' => null
            ], 403);
        }

        $token = $user->createToken('auth_token')->accessToken;

        // Log login activity
        activity()
            ->useLog('auth')
            ->causedBy($user)
            ->performedOn($user)
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => 'api',
            ])
            ->log('User logged in via API');

        $userData = $user->toArray();
        if (!empty($userData['photo'])) {
            $userData['photo'] = url(Storage::url($userData['photo']));
        }

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => [
                'user' => $userData,
                'access_token' => $token,
                'token_type' => 'Bearer'
            ]
        ], 200);
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        $userData = $user->toArray();
        if (!empty($userData['photo'])) {
            $userData['photo'] = url(Storage::url($userData['photo']));
        }

        return response()->json([
            'status' => true,
            'message' => 'Data profil berhasil diambil',
            'data' => $userData
        ], 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // Log logout activity
        activity()
            ->useLog('auth')
            ->causedBy($user)
            ->performedOn($user)
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'method' => 'api',
            ])
            ->log('User logged out via API');

        $user->token()->revoke();

        return response()->json([
            'status' => true,
            'message' => 'Logout berhasil',
            'data' => null
        ], 200);
    }
}