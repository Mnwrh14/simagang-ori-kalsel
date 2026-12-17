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
    Schema::create('work_schedules', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama preset (contoh: Hari Biasa, Masa Karhutla)
        $table->time('max_jam_masuk')->default('08:30:00'); // Batas jam masuk tepat waktu
        $table->time('jam_pulang_minimal')->default('16:00:00'); // Jam minimal pulang
        $table->boolean('is_active')->default(false); // Penanda preset yang sedang berlaku
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_schedules');
    }
};
