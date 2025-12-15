<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidan extends Model
{
    protected $table = 'bidan';
    protected $primaryKey = 'id'; // sesuai DB migration
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_bidan',
        'no_hp',
        'alamat',
        'foto_bidan'
    ];

    // Relasi many-to-many ke layanan
   public function layanan()
{
    return $this->belongsToMany(
        Layanan::class,   // Model target
        'bidan_layanan',  // Pivot table
        'bidan_id',       // FK di pivot ke bidan
        'layanan_id'      // FK di pivot ke layanan
    );
}


    // Relasi ke jadwal bidan
    public function jadwal()
    {
        return $this->hasMany(JadwalBidan::class, 'bidan_id', 'id');
    }
}
