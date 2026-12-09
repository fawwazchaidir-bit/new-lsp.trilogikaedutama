<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\UserData;
use App\Support\SignatureImage;
use App\Support\Signatures;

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
        $request->validate([
            'signature' => 'required|string|max:' . SignatureImage::MAX_LENGTH,
        ]);

        $png = SignatureImage::toPng($request->input('signature'));
        if ($png === null) {
            throw ValidationException::withMessages(['signature' => 'Tanda tangan harus berupa gambar.']);
        }

        $user = Auth::user();
        $userData = $user->userData ?? new UserData(['user_id' => $user->id]);
        $oldPath = $userData->signature_path;

        // Nama dan ekstensi ditentukan server; file disimpan di disk private.
        $userData->signature_path = Signatures::store($png);
        $userData->save();

        Signatures::delete($oldPath);

        return redirect()->back()->with('success_signature', 'Tanda tangan berhasil diperbarui.');
    }
}
