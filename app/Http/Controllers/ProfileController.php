<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;     // WAJIB
use Illuminate\Support\Facades\Storage; // WAJIB
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function uploadAvatar(Request $request)
{
    $request->validate([
        'avatar' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:3072'
    ]);

    $user = Auth::user();

    // Hapus foto lama (kalau bukan default)
    if ($user->avatar && $user->avatar !== 'default.jpg') {
        if (Storage::exists('public/avatars/' . $user->avatar)) {
            Storage::delete('public/avatars/' . $user->avatar);
        }
    }

    // Simpan file baru
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');
        $filename = $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();

        // **PENTING:** gunakan storeAs dengan disk 'public'
        $file->storeAs('avatars', $filename, 'public');

        // Update database
        $user->avatar = $filename;
        $user->save();
    }

    return back()->with('success', 'Foto profil berhasil diubah!');
}

}