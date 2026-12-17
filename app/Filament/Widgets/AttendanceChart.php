<?php

namespace App\Filament\Widgets;

use App\Models\Attendance;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class AttendanceChart extends ChartWidget
{
    protected ?string $heading = 'Statistik Kehadiran 7 Hari Terakhir';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $dateColumn = Schema::hasColumn('attendances', 'tanggal')
            ? 'tanggal'
            : (Schema::hasColumn('attendances', 'date') ? 'date' : 'created_at');

        $statusColumn = collect(['status', 'keterangan', 'jenis_absen', 'tipe', 'status_kehadiran', 'jenis'])
            ->first(fn ($col) => Schema::hasColumn('attendances', $col));

        $labels = [];
        $dataWfo = [];
        $dataWfh = [];
        $dataIzin = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $labels[] = $tanggal->translatedFormat('D, d M');

            if ($statusColumn) {
                $dataWfo[] = Attendance::whereDate($dateColumn, $tanggal)
                    ->whereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%wfo%'])
                    ->count();

                $dataWfh[] = Attendance::whereDate($dateColumn, $tanggal)
                    ->whereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%wfh%'])
                    ->count();

                $dataIzin[] = Attendance::whereDate($dateColumn, $tanggal)
                    ->where(function ($query) use ($statusColumn) {
                        $query->whereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%izin%'])
                              ->orWhereRaw("LOWER(`{$statusColumn}`) LIKE ?", ['%sakit%']);
                    })
                    ->count();
            } else {
                $dataWfo[] = Attendance::whereDate($dateColumn, $tanggal)->count();
                $dataWfh[] = 0;
                $dataIzin[] = 0;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Hadir WFO',
                    'data' => $dataWfo,
                    'borderColor' => '#16a34a',
                    'backgroundColor' => 'rgba(22, 163, 74, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Hadir WFH',
                    'data' => $dataWfh,
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Izin / Sakit',
                    'data' => $dataIzin,
                    'borderColor' => '#dc2626',
                    'backgroundColor' => 'rgba(220, 38, 38, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
