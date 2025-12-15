<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = [
        'pasien_id',
        'layanan_id',
        'bidan_id',
        'tanggal_booking',
        'jam_booking',
        'status',
        'catatan',
    ];

    // Hapus $appends ini jika tidak perlu
    protected $appends = ['nama_pasien'];

  public function user()
{
    return $this->belongsTo(User::class, 'pasien_id');
}

public function keluarga()
{
    return $this->belongsTo(Keluarga::class, 'pasien_id');
}


   public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id', 'id');
    }

   public function layanan()
{
    return $this->belongsTo(Layanan::class, 'layanan_id', 'id');
}

public function bidan()
{
    return $this->belongsTo(Bidan::class, 'bidan_id', 'id');
}


    // Helper method untuk mendapatkan nama
    public function getNamaPasienAttribute()
    {
        if ($this->user) {
            return $this->user->name;
        }
        
        if ($this->keluarga) {
            return $this->keluarga->nama;
        }
        
        if ($this->pasien) {
            return $this->pasien->nama;
        }
        
        return '-';
    }
}
