<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        return view('admin.pages.settings.index');
    }

    /**
     * Update admin profile.
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'jobdesc' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $user = auth()->user();

        DB::beginTransaction();
        try {
            $data = [
                'name' => $request->name,
                'phone' => $request->phone,
                'jobdesc' => $request->jobdesc,
            ];

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($user->photo && Storage::exists($user->photo)) {
                    Storage::delete($user->photo);
                }

                $path = $request->file('photo')->store('photos', 'public');
                $data['photo'] = $path;
            }

            $user->update($data);

            // Log activity
            activity()
                ->useLog('settings')
                ->causedBy($user)
                ->performedOn($user)
                ->log('Admin updated profile');

            DB::commit();

            return redirect()->back()->with('success', 'Profile updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update profile')->withInput();
        }
    }

    /**
     * Update admin password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Current password is incorrect')
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            // Log activity
            activity()
                ->useLog('settings')
                ->causedBy($user)
                ->performedOn($user)
                ->log('Admin changed password');

            DB::commit();

            return redirect()->back()->with('success', 'Password updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update password')
                ->withInput();
        }
    }
}
