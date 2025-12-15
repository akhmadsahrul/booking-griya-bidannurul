<?php

namespace App\Http\Controllers;

use App\Models\Bidan;
use Illuminate\Http\Request;

class BidanController extends Controller
{
    public function index()
    {
        $bidan = Bidan::orderBy('id', 'DESC')->get();
        return view('admin.databidan', compact('bidan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidan' => 'required',
            'no_hp'      => 'nullable',
            'alamat'     => 'nullable',
            'foto_bidan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto
        $foto = null;
        if ($request->hasFile('foto_bidan')) {
            $foto = $request->file('foto_bidan')->store('fotobidan', 'public');
        }

        Bidan::create([
            'nama_bidan' => $request->nama_bidan,
            'no_hp'      => $request->no_hp,
            'alamat'     => $request->alamat,
            'foto_bidan' => $foto,
        ]);

        return redirect()->back()->with('success', 'Bidan berhasil ditambahkan');
    }


   public function update(Request $request, $id)
{
    $request->validate([
        'nama_bidan' => 'required',
        'foto_bidan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $bidan = Bidan::findOrFail($id);

    // Jika upload foto baru
    if ($request->hasFile('foto_bidan')) {

        // Hapus foto lama jika ada
        if ($bidan->foto_bidan && file_exists(storage_path('app/public/' . $bidan->foto_bidan))) {
            unlink(storage_path('app/public/' . $bidan->foto_bidan));
        }

        $foto = $request->file('foto_bidan')->store('fotobidan', 'public');
    } else {
        $foto = $bidan->foto_bidan; // tetap pakai lama
    }

    $bidan->update([
        'nama_bidan' => $request->nama_bidan,
        'no_hp'      => $request->no_hp,
        'alamat'     => $request->alamat,
        'foto_bidan' => $foto,
    ]);

    return redirect()->back()->with('success', 'Bidan berhasil diupdate');
}


    public function destroy($id)
    {
        $bidan = Bidan::findOrFail($id);
        $bidan->delete();

        return redirect()->back()->with('success', 'Bidan berhasil dihapus');
    }
}
