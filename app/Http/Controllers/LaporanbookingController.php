<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class LaporanbookingController extends Controller
{
    public function index(Request $request)
{
    // Ambil semua data selesai & batal sebagai default
    $query = Booking::with(['pasien', 'layanan', 'bidan'])
        ->whereIn('status', ['selesai', 'batal']);

    // === FILTER TANGGAL ===
    if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
        $query->whereBetween('tanggal_booking', [
            $request->tanggal_awal,
            $request->tanggal_akhir
        ]);
    }

    // === FILTER STATUS ===
    if ($request->filled('status') && $request->status !== 'semua') {
        $query->where('status', $request->status);
    }

    // === FILTER CEPAT 1 BULAN TERAKHIR ===
    if ($request->filter_cepat == '1bulan') {
        $query->where('tanggal_booking', '>=', now()->subMonth());
    }

    // === FILTER CEPAT 3 BULAN TERAKHIR ===
    if ($request->filter_cepat == '3bulan') {
        $query->where('tanggal_booking', '>=', now()->subMonths(3));
    }

    // Ambil hasilnya
    $booking = $query->orderBy('tanggal_booking', 'desc')->get();

    return view('admin.laporanbooking', compact('booking'));
}


}
