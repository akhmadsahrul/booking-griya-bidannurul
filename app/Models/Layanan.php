<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $table = 'layanan';
    protected $primaryKey = 'id'; // HARUS 'id', sesuai migration
    public $incrementing = true;

    protected $fillable = [
        'nama_layanan',
        'deskripsi',
        'harga',
        'foto_layanan'
    ];

 public function bidan()
{
    return $this->belongsToMany(
        Bidan::class,
        'bidan_layanan',
        'layanan_id',   // FK pivot ke layanan
        'bidan_id'      // FK pivot ke bidan
    );
}

}
