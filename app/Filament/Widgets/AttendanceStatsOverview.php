<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AttendanceStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $hariIni = Carbon::today();

        // Deteksi otomatis nama kolom tanggal
        $dateColumn = Schema::hasColumn('attendances', 'tanggal')
            ? 'tanggal'
            : (Schema::hasColumn('attendances', 'date') ? 'date' : 'created_at');

        // Deteksi otomatis nama kolom status/keterangan di tabel attendances
        $statusColumn = collect(['status', 'keterangan', 'jenis_absen', 'tipe', 'status_kehadiran', 'jenis'])
            ->first(fn ($col) => Schema::hasColumn('attendances', $col));

        $totalPeserta = User::where('role', 'magang')->count();

        if ($statusColumn) {
            $hadirWfo = Attendance::whereDate($dateColumn, $hariIni)
                ->whereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%wfo%'])
                ->count();

            $hadirWfh = Attendance::whereDate($dateColumn, $hariIni)
                ->whereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%wfh%'])
                ->count();

            $izinSakit = Attendance::whereDate($dateColumn, $hariIni)
                ->where(function ($query) use ($statusColumn) {
                    $query->whereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%izin%'])
                          ->orWhereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%sakit%']);
                })
                ->count();
        } else {
            // Jika tidak ada kolom status khusus, hitung semua absensi hari ini sebagai WFO
            $hadirWfo = Attendance::whereDate($dateColumn, $hariIni)->count();
            $hadirWfh = 0;
            $izinSakit = 0;
        }

        return [
            Stat::make('Total Peserta Magang', $totalPeserta)
                ->description('Peserta terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Hadir WFO Hari Ini', $hadirWfo)
                ->description('Bekerja di kantor')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('success'),

            Stat::make('Hadir WFH Hari Ini', $hadirWfh)
                ->description('Bekerja dari rumah')
                ->descriptionIcon('heroicon-m-home')
                ->color('info'),

            Stat::make('Izin / Sakit', $izinSakit)
                ->description('Pengajuan izin hari ini')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('danger'),
        ];
    }
}
