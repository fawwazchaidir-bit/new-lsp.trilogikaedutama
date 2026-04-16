<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\UserData;

class AdminProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $userData = $user->userData ?? new UserData();
        return view('admin.profile.index', compact('user', 'userData'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
        ]);

        // Update User
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('status', 'profile-updated'); // Use 'status' to match Breeze conventions if desired, but let's use 'success_profile'
    }

    public function updateSignature(Request $request) {
        $user = Auth::user();
        $userData = $user->userData ?? new UserData(['user_id' => $user->id]);

        $request->validate([
            'signature' => 'required|string' // this will be base64
        ]);

        $image_parts = explode(";base64,", $request->signature);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $file_name = 'signature_' . time() . '_' . $user->id . '.' . $image_type;
        $path = 'signatures/' . $file_name;

        // Delete old signature if exists
        if ($userData->signature_path && Storage::disk('public')->exists($userData->signature_path)) {
            Storage::disk('public')->delete($userData->signature_path);
        }

        Storage::disk('public')->put($path, $image_base64);
        $userData->signature_path = $path;
        $userData->save();

        return redirect()->back()->with('success_signature', 'Tanda tangan berhasil diperbarui.');
    }
}
