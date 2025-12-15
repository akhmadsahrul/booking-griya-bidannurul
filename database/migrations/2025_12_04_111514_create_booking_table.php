<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pasien_id')
                ->constrained('pasien')
                ->onDelete('cascade');

            $table->foreignId('layanan_id')
                ->constrained('layanan')
                ->onDelete('cascade');

            // relasi ke tabel bidan
            $table->foreignId('bidan_id')
                ->constrained('bidan')
                ->onDelete('cascade');

            $table->date('tanggal_booking');
            $table->time('jam_booking')->nullable();

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'selesai',
                'batal'
            ])->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
