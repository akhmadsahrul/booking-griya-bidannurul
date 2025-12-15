<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bidan;
use App\Models\Layanan;
use App\Models\JadwalBidan;

class AdminBidanController extends Controller
{
    // =========================
    // ASSIGN LAYANAN KE BIDAN
    // =========================

    // Tampilkan form assign layanan
    public function assignLayanan()
    {
        $bidan = Bidan::all();
        $layanan = Layanan::all();
        return view('admin.jadwalbidan', compact('bidan', 'layanan'));
    }

    // Simpan assign layanan
    public function storeAssignLayanan(Request $request)
    {
        $request->validate([
            'bidan_id' => 'required',
            'layanan_id' => 'required|array',
        ]);

        $bidan = Bidan::findOrFail($request->bidan_id);
        $bidan->layanan()->sync($request->layanan_id); // simpan pivot

        return back()->with('success', 'Layanan berhasil diassign ke bidan');
    }

    // =========================
    // CRUD JADWAL BIDAN
    // =========================

    // Tampilkan semua jadwal
    public function jadwalIndex()
    {
        $jadwal = JadwalBidan::with('bidan', 'layanan')->get();
        $bidan = Bidan::all();
        $layanan = Layanan::all();
        return view('admin.jadwalbidan', compact('jadwal', 'bidan', 'layanan'));
    }

    // Simpan jadwal baru
    public function jadwalStore(Request $request)
    {

        $request->validate([
            'bidan_id' => 'required',
            'layanan_id' => 'required', // wajib diisi
            'hari' => 'required',
            'tanggal' => 'required|date', // kalau ada kolom tanggal
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kuota' => 'required|integer|min:1'
        ]);

        JadwalBidan::create([
            'bidan_id' => $request->bidan_id,
            'layanan_id' => $request->layanan_id,
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota,
        ]);


        return back()->with('success', 'Jadwal berhasil ditambahkan');
    }

    // Edit jadwal
    public function jadwalEdit($id)
    {
        $jadwal = JadwalBidan::findOrFail($id);
        $bidan = Bidan::all();
        return view('admin.jadwalbidan', compact('jadwal', 'bidan'));
    }

    // Update jadwal
    public function jadwalUpdate(Request $request, $id)
    {
        $request->validate([
            'bidan_id' => 'required',
            'layanan_id' => 'required',
            'tanggal' => 'required|date',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kuota' => 'required|integer|min:1'
        ]);

        JadwalBidan::findOrFail($id)->update($request->all());

        return redirect()->back()->with('success', 'Jadwal berhasil diupdate');
    }


    // Hapus jadwal
    public function jadwalDestroy($id)
    {
        $jadwal = JadwalBidan::findOrFail($id);
        $jadwal->delete();
        return back()->with('success', 'Jadwal berhasil dihapus');
    }
}
