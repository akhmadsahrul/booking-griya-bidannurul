<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keluarga;
use Illuminate\Support\Facades\Auth;

class KeluargaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required|string',
            'hubungan'=>'required|string',
        ]);

        Keluarga::create([
            'created_by_user_id' => Auth::id(),
            'nama' => $request->nama,
            'hubungan' => $request->hubungan,
            'no_hp' => $request->no_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->back()->with('success','Anggota keluarga ditambahkan.');
    }

    public function destroy($id)
    {
        $k = Keluarga::where('created_by_user_id', Auth::id())->findOrFail($id);
        $k->delete();
        return redirect()->back()->with('success','Anggota keluarga dihapus.');
    }

    public function edit($id)
    {
        $k = Keluarga::where('created_by_user_id', Auth::id())->findOrFail($id);
        return view('pasien.keluarga_edit', compact('k'));
    }

    public function update(Request $request, $id)
{
    $keluarga = Keluarga::findOrFail($id);

    $keluarga->update([
        'nama' => $request->nama,
        'hubungan' => $request->hubungan,
        'no_hp' => $request->no_hp,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    return back()->with('success', 'Data anggota keluarga berhasil diperbarui.');
}

}
