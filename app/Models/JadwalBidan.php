<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalBidan extends Model
{
     use HasFactory;

    protected $table = 'jadwal_bidan';
   protected $fillable = [
        'bidan_id',
        'layanan_id',
        'hari',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota',
    ];


  public function bidan()
{
     return $this->belongsTo(Bidan::class, 'bidan_id', 'id'); // pastikan 'bidan_id' sesuai nama kolom
}

    // Hitung slot yang tersisa
    public function slotTersedia($tanggal)
    {
        $jumlahBooking = Booking::where('bidan_id', $this->bidan_id)
            ->where('tanggal_booking', $tanggal)
            ->where('jam_booking', '>=', $this->jam_mulai)
            ->where('jam_booking', '<=', $this->jam_selesai)
            ->count();

        return $this->kuota - $jumlahBooking;
    }

   public function layanan()
{
    return $this->belongsTo(Layanan::class, 'layanan_id', 'id');
}

}
