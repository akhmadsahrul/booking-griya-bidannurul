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
        Schema::table('jadwal_bidan', function (Blueprint $table) {
          $table->foreignId('layanan_id')->after('bidan_id')->constrained('layanan')->onDelete('cascade');
        $table->date('tanggal')->nullable()->after('kuota'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_bidan', function (Blueprint $table) {
            //
        });
    }
};
