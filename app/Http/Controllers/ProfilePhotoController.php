<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilePhotoController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:2048'], // max 2MB
        ]);

        $user = $request->user();

        // Hapus foto lama kalau ada
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        // Simpan foto baru ke storage/app/public/avatars
        $path = $request->file('photo')->store('avatars', 'public');

        // Simpan path di kolom photo
        $user->photo = $path;
        $user->save();

        return back()->with('status', 'Foto profil berhasil diperbarui.');
    }
}
w