<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Redirect ke Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Callback dari Google
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal login dengan Google.');
        }

        // Cari user berdasarkan email
        $user = User::where('email', $googleUser->getEmail())->first();

        // Kalau belum ada → buat user baru (role default = student)
        if (! $user) {
            $user = User::create([
                'name'              => $googleUser->getName() ?? $googleUser->getNickname() ?? 'User',
                'email'             => $googleUser->getEmail(),
                // password random (tidak dipakai, hanya supaya field tidak null)
                'password'          => bcrypt(uniqid('google_', true)),
                'role'              => 'student', // default student
                'email_verified_at' => now(),
            ]);
        }

        // Login kan user
        Auth::login($user, true);

        // Pakai logic redirect dashboard yang sudah ada
        return redirect()->route('dashboard');
    }
}
