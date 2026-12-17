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
    Schema::table('users', function (Blueprint $table) {
        $table->string('instansi')->nullable()->after('email'); // Contoh: Politeknik Hasnur
        $table->string('prodi')->nullable()->after('instansi');  // Contoh: D3 Teknik Informatika
        $table->year('tahun_penerimaan')->nullable()->after('prodi'); // Contoh: 2026
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['instansi', 'prodi', 'tahun_penerimaan']);
    });
}
};
