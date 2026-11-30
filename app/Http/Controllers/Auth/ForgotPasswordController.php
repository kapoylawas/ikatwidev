<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        //return inertia
        return inertia('Auth/LupaPassword');
    }
    public function store(Request $request)
    {
        $request->validate([
            'no_anggota' => 'required|string',
            'nik'        => 'required|string',
        ]);

        $identifier = trim($request->no_anggota);
        // Normalisasi NIK: hanya digit (abaikan spasi, titik, tanda kutip dari input/data lama)
        $nik = preg_replace('/\D+/', '', $request->nik);

        // Mencari user berdasarkan (no_anggota atau email) dan NIK (dibandingkan setelah dinormalisasi)
        $user = User::where(function ($q) use ($identifier) {
            $q->where('no_anggota', $identifier)
              ->orWhere('email', $identifier);
        })
        ->get()
        ->first(fn ($u) => $nik !== '' && preg_replace('/\D+/', '', (string) $u->nik) === $nik);

        if ($user) {
            // Password baru = 16 digit NIK (digit saja, sesuai petunjuk di halaman reset)
            $user->password = bcrypt($nik);
            $user->save();

            // Redirect ke route login dengan notifikasi sukses
            return redirect()->route('login')->with('success', 'Password berhasil direset! Password baru Anda adalah NIK Anda. Silakan login.');
        }

        // Jika user tidak ditemukan, redirect dengan pesan error
        return back()->withErrors([
            'meta' => 'Nomor Anggota / Email atau NIK tidak sesuai.',
        ]);
    }
}
