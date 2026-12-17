<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\WorkSchedule;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun untuk Admin / Staf Ombudsman
        User::updateOrCreate(
            ['email' => 'admin@ombudsman.go.id'],
            [
                'name' => 'Staf Pembimbing Ombudsman',
                'password' => bcrypt('password123'),
                'role' => 'admin',
                'universitas' => null,
                'shift' => 'Shift Pagi',
            ]
        );

        // 2. Akun untuk Mahasiswa Magang (Akun Simulasi)
        User::updateOrCreate(
            ['email' => 'rian@mahasiswa.com'],
            [
                'name' => 'Ahmad Rian',
                'password' => bcrypt('magang2026'),
                'role' => 'magang',
                'universitas' => 'Politeknik Hasnur',
                'shift' => 'Senin - Kamis (WFO) & Jumat (WFH)',
            ]
        );

        // 3. Data Default Segmen / Skema Jam Kerja Dinamis
        WorkSchedule::updateOrCreate(
            ['name' => 'Hari Biasa (Normal)'],
            [
                'max_jam_masuk' => '08:30:00',
                'jam_pulang_minimal' => '16:00:00',
                'is_active' => true,
            ]
        );

        WorkSchedule::updateOrCreate(
            ['name' => 'Masa Karhutla / Tanggap Darurat'],
            [
                'max_jam_masuk' => '09:00:00',
                'jam_pulang_minimal' => '16:00:00',
                'is_active' => false,
            ]
        );
    }
}
