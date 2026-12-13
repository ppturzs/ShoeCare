<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('Google')->user();

            $pelanggan = Pelanggan::where('google_id', $googleUser->id)->first();

            if (!$pelanggan) {
                // Cek apakah email sudah terdaftar
                $pelanggan = Pelanggan::where('email', $googleUser->email)->first();

                if ($pelanggan) {
                    // Update google_id
                    $pelanggan->update([
                        'google_id' => $googleUser->id,
                        'avatar'    => $googleUser->avatar,
                    ]);
                } else {
                    // Buat akun baru
                    $pelanggan = Pelanggan::create([
                        'google_id' => $googleUser->id,
                        'nama'      => $googleUser->name,
                        'email'     => $googleUser->email,
                        'avatar'    => $googleUser->avatar,
                        'password'  => bcrypt(str()->random(16)),
                    ]);
                }
            }

            Auth::guard('pelanggan')->login($pelanggan);

            return redirect()->route('user.dashboard');

        } catch (\Exception $e) {
            return redirect()->route('pelanggan.login')
                ->with('error', 'Login Google gagal. Silakan coba lagi.');
        }
    }
}