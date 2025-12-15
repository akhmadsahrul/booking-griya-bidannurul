<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;


class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('id', 'desc')->paginate(10);
        return view('admin.datalayanan', compact('layanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'foto_layanan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = null;
        if ($request->hasFile('foto_layanan')) {
            $foto = $request->file('foto_layanan')->store('fotolayanan', 'public');
        }

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'foto_layanan' => $foto
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil ditambahkan!');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'foto_layanan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $layanan = Layanan::findOrFail($id);

        $foto = $layanan->foto_layanan;

        if ($request->hasFile('foto_layanan')) {
            // hapus foto lama
            if ($foto && file_exists(storage_path('app/public/' . $foto))) {
                unlink(storage_path('app/public/' . $foto));
            }

            // upload baru
            $foto = $request->file('foto_layanan')->store('fotolayanan', 'public');
        }

        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'foto_layanan' => $foto
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil diperbarui!');
    }


    public function destroy($id)
    {
        Layanan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Layanan berhasil dihapus!');
    }
}
