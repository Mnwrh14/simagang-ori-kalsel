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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // --- TAMBAHKAN KODE INI ---
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->time('mulai_istirahat')->nullable();
            $table->time('selesai_istirahat')->nullable();
            $table->enum('status_kehadiran', ['WFO', 'WFH', 'Izin'])->default('WFO');
            $table->string('bukti_wfh')->nullable(); // Untuk simpan foto WFH hari Jumat
            // --------------------------

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
