<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Keluarga;
use Illuminate\Support\Facades\Auth;

class ProfilePasienController extends Controller
{
public function index()
{
    $user = Auth::user();

    // Data pasien milik user ini
    $pasien = Pasien::where('created_by_user_id', $user->id)->first();

    // Data keluarga milik user ini
    $keluarga = Keluarga::where('created_by_user_id', $user->id)
                        ->orderBy('id', 'desc')
                        ->get();

    // kirim semua data ke view
    return view('profilepasien', compact('user', 'pasien', 'keluarga'));
}


    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable',
            'hubungan' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
        ]);

        $user = Auth::user();

        $pasien = Pasien::updateOrCreate(
            ['created_by_user_id' => $user->id],
            [
                'nama' => $request->nama,
                'nik' => $request->nik,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'hubungan' => $request->hubungan,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
            ]
        );

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
