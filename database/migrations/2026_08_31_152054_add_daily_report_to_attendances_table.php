<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->text('activity_note')->nullable()->after('note'); // Catatan kegiatan harian
            $table->string('activity_proof')->nullable()->after('activity_note'); // File/Foto bukti kegiatan
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['activity_note', 'activity_proof']);
        });
    }
};
