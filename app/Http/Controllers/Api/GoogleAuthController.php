<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        $url = Socialite::driver('google')->stateless()->redirect()->getTargetUrl();

        return response()->json([
            'status' => true,
            'message' => 'URL redirect Google berhasil dibuat',
            'data' => [
                'redirect_url' => $url
            ]
        ], 200);
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    // 'photo' => $googleUser->getAvatar(),
                    'password' => Hash::make(Str::random(16)),
                    'email_verified_at' => now(),
                ]);
            } else {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    // 'photo' => $googleUser->getAvatar(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            }

            $token = $user->createToken('auth_token')->accessToken;

            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000') . '/auth/callback?token=' . $token;

            return redirect()->away($frontendUrl);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal autentikasi dengan Google: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}