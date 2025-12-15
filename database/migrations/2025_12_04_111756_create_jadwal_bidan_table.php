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
        Schema::create('jadwal_bidan', function (Blueprint $table) {
            $table->id();

            // relasi ke tabel bidan
            $table->foreignId('bidan_id')
                ->constrained('bidan')
                ->onDelete('cascade');

            $table->enum('hari', [
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat',
                'Sabtu',
                'Minggu'
            ]);

            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->integer('kuota')->default(10);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_bidan');
    }
};
