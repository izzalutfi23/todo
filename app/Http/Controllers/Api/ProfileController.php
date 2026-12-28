<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'jobdesc' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $user->update([
            'name' => $request->name,
            'jobdesc' => $request->jobdesc,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Profil berhasil diperbarui',
            'data' => $user
        ], 200);
    }

    public function updatePhoto(Request $request, FileStorageService $files)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $oldPhoto = $user->photo;

        $path = $files->upload($request->file('photo'), 'profiles');

        $user->update([
            'photo' => $path
        ]);

        $files->delete($oldPhoto);

        return response()->json([
            'status' => true,
            'message' => 'Foto profil berhasil diperbarui',
            'data' => [
                'photo_url' => $user->photo_url
            ]
        ], 200);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();
        
        $isGoogleUser = $user->google_id !== null;

        $rules = [
            'new_password' => 'required|string|min:5|confirmed',
        ];

        if (!$isGoogleUser) {
            $rules['old_password'] = 'required|string';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'data' => $validator->errors()
            ], 422);
        }

        if (!$isGoogleUser) {
            if (!Hash::check($request->old_password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Password lama tidak sesuai',
                    'data' => null
                ], 400);
            }
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'status' => true,
            'message' => $isGoogleUser 
                ? 'Password berhasil dibuat. Anda sekarang bisa login via Email atau Google.' 
                : 'Password berhasil diperbarui',
            'data' => null
        ], 200);
    }
}