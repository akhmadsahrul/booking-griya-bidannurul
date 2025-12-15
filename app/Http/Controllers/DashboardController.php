<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pasien;
use App\Models\Bidan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // statistik
         $jumlahBooking = Booking::whereNotIn('status', ['selesai', 'batal'])->count();

        $jumlahPasien = Pasien::count();
        $jumlahBidan = Bidan::count();
        $jumlahBookingSelesai = Booking::where('status','selesai')->count();

        // data bulanan (tahun berjalan) -> jumlah per bulan (1..12)
        $bookingPerBulan = Booking::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total','bulan')
            ->toArray();

        $dataBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataBulanan[] = isset($bookingPerBulan[$i]) ? (int)$bookingPerBulan[$i] : 0;
        }

        // pie data
        $pieData = [
            'menunggu'  => Booking::where('status','menunggu')->count(),
            'disetujui' => Booking::where('status','disetujui')->count(),
            'selesai'   => Booking::where('status','selesai')->count(),
            'batal'     => Booking::where('status','batal')->count(),
            'ditolak'   => Booking::where('status','ditolak')->count(),
        ];

        return view('admin.dashboard', compact(
            'jumlahBooking','jumlahPasien','jumlahBidan','jumlahBookingSelesai','dataBulanan','pieData'
        ));
    }
}
