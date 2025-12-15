<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pasien;
use App\Models\Layanan;
use App\Models\Bidan;
use App\Models\Keluarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JadwalBidan;

class BookingController extends Controller
{

    public function store(Request $request)
    {
        // =========================
        // 1. VALIDASI INPUT
        // =========================
        $request->validate([
            'pasien_select'   => 'required',
            'layanan_id'      => 'required|exists:layanan,id',
            'bidan_id'        => 'required|exists:bidan,id',
            'tanggal_booking' => 'required|date',
            'jam_booking'     => 'required',
            'catatan'         => 'nullable|string',
        ]);

        // =========================
        // 2. TENTUKAN PASIEN FINAL
        // =========================
        $value = $request->pasien_select;
        $pasienId = null;

        if (str_starts_with($value, 'keluarga-')) {
            $kelId = intval(substr($value, 9));
            $kel = \App\Models\Keluarga::where('id', $kelId)
                ->where('created_by_user_id', auth()->id())
                ->firstOrFail();

            $pasien = \App\Models\Pasien::firstOrCreate(
                [
                    'created_by_user_id' => auth()->id(),
                    'nama' => $kel->nama,
                    'tanggal_lahir' => $kel->tanggal_lahir,
                ],
                [
                    'jenis_kelamin' => $kel->jenis_kelamin,
                    'hubungan' => $kel->hubungan,
                    'no_hp' => $kel->no_hp,
                ]
            );

            $pasienId = $pasien->id;
        } elseif (str_starts_with($value, 'user-')) {

            $user = auth()->user();

            $pasien = \App\Models\Pasien::firstOrCreate(
                [
                    'created_by_user_id' => $user->id,
                    'hubungan' => 'Pemilik Akun',
                ],
                [
                    'nama' => $user->name,
                    'no_hp' => $user->no_hp ?? '',
                ]
            );

            $pasienId = $pasien->id;
        } else {
            $pasienId = intval($value);
        }

        // =========================
        // 3. CEK PASIEN MASIH MENUNGGU
        // =========================
        $pending = Booking::where('pasien_id', $pasienId)
            ->where('status', 'menunggu')
            ->exists();

        if ($pending) {
            return back()->with('cannot_book', true);
        }

        // =========================
        // 4. CEK KUOTA JADWAL (FIX)
        // =========================
        $jadwal = JadwalBidan::where('bidan_id', $request->bidan_id)
            ->where('tanggal', $request->tanggal_booking)
            ->where('jam_mulai', $request->jam_booking)
            ->firstOrFail();

        // hitung booking aktif untuk slot ini
        $jumlahBooking = Booking::where('bidan_id', $request->bidan_id)
            ->where('tanggal_booking', $request->tanggal_booking)
            ->where('jam_booking', $request->jam_booking)
            ->whereNotIn('status', ['batal'])
            ->count();

        if ($jumlahBooking >= $jadwal->kuota) {
            return back()->with('kuota_penuh', true);
        }


        // =========================
        // 5. SIMPAN BOOKING
        // =========================
        Booking::create([
            'pasien_id' => $pasienId,
            'layanan_id' => $request->layanan_id,
            'bidan_id' => $request->bidan_id,
            'tanggal_booking' => $request->tanggal_booking,
            'jam_booking' => $request->jam_booking,
            'catatan' => $request->catatan,
            'status' => 'menunggu',
        ]);


        return redirect()->route('riwayat.booking')
            ->with('success', 'Booking berhasil dibuat.');
    }






    public function create()
    {
        $user = auth()->user();

        // Ambil pasien utama dari tabel pasien
        $pasienFromDB = \App\Models\Pasien::where('created_by_user_id', $user->id)->first();

        $pasienUtama = (object)[
            'id' => 'user-' . $user->id,
            'name' => $user->name,
            'no_hp' => $pasienFromDB->no_hp ?? ''
        ];

        $keluarga = \App\Models\Keluarga::where('created_by_user_id', $user->id)->get();
        $layanan  = \App\Models\Layanan::all();
        $bidan    = \App\Models\Bidan::all();

        return view('booking', compact('pasienUtama', 'keluarga', 'layanan', 'bidan'));
    }

    // Ambil bidan yang bisa melayani layanan tertentu
    public function getBidanByLayanan($layanan_id)
    {
        try {
            // Ambil bidan yang punya jadwal untuk layanan ini
            $bidan = JadwalBidan::where('layanan_id', $layanan_id)
                ->with('bidan')
                ->get()
                ->pluck('bidan') // ambil objek bidan
                ->unique('id')   // hapus duplikat
                ->values();      // reset index array

            $data = $bidan->map(function ($b) {
                return [
                    'id' => $b->id,
                    'nama_bidan' => $b->nama_bidan
                ];
            });

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }






    // Ambil jadwal bidan berdasarkan bidan_id
    public function getJadwalByBidan($bidan_id)
    {
        try {
            // Ambil semua jadwal bidan yang aktif, urut berdasarkan tanggal & jam_mulai
            $jadwal = JadwalBidan::where('bidan_id', $bidan_id)
                ->orderBy('tanggal')
                ->orderBy('jam_mulai')
                ->get(['tanggal', 'jam_mulai', 'jam_selesai']);

            // Group jadwal per tanggal
            $grouped = $jadwal->groupBy('tanggal')->map(function ($items, $key) {
                return $items->map(function ($j) {
                    return [
                        'jam_mulai' => $j->jam_mulai,
                        'jam_selesai' => $j->jam_selesai
                    ];
                });
            });

            return response()->json($grouped);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    // Di Controller Anda
    public function riwayat()
    {
        $user = auth()->user();

        // Ambil SEMUA pasien yang dibuat user (user sendiri + anak/keluarga)
        $pasienIds = Pasien::where('created_by_user_id', $user->id)->pluck('id');

        if ($pasienIds->isEmpty()) {
            return view('riwayatbooking', ['booking' => []]);
        }

        // Ambil booking berdasarkan semua pasien_id
        $booking = Booking::with(['pasien', 'layanan', 'bidan'])
            ->whereIn('pasien_id', $pasienIds)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('riwayatbooking', compact('booking'));
    }



    public function kartu($id)
    {
        $booking = \App\Models\Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('kartubooking', compact('booking'));
    }

    public function batal($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'batal';
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibatalkan!'
        ]);
    }

    public function indexAdmin()
    {
        $booking = Booking::with(['pasien', 'layanan', 'bidan'])
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.databooking', compact('booking'));
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'disetujui';
        $booking->save();

        return back()->with('success', 'Booking disetujui.');
    }
    public function done($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'selesai';
        $booking->save();

        return back()->with('success', 'Booking ditandai selesai.');
    }
    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);

        // Jika status sudah selesai → tidak boleh dibatalkan
        if ($booking->status == 'selesai') {
            return back()->with('error', 'Booking yang sudah selesai tidak dapat dibatalkan.');
        }

        $booking->status = 'batal';
        $booking->save();

        return back()->with('success', 'Booking dibatalkan.');
    }
}
