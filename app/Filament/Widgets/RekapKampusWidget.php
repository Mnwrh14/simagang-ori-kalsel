<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class RekapKampusWidget extends BaseWidget
{
    protected static ?string $heading = 'Rekapitulasi Data Peserta Magang';

    protected int | string | array $columnSpan = 'full';

    // Matikan lazy loading agar tidak muncul kotak putih kosong saat dimuat
    protected static bool $isLazy = false;

    public static function canView(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        $subquery = User::query()
            ->where('role', 'magang')
            ->select(
                DB::raw('MIN(id) as id'),
                'universitas',
                'prodi',
                'periode_magang',
                DB::raw('count(id) as total_mahasiswa'),
                // Menggunakan CONCAT_WS yang jauh lebih aman di MySQL
                DB::raw("GROUP_CONCAT(CONCAT_WS(' - ', name, NULLIF(no_hp, '')) ORDER BY name ASC SEPARATOR ', ') as daftar_nama")
            )
            ->groupBy('periode_magang', 'universitas', 'prodi');

        return $table
            ->query(
                User::query()->fromSub($subquery, 'users')
            )
            ->defaultSort('universitas', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('periode_magang')
                    ->label('Periode Magang')
                    ->badge()
                    ->color('warning')
                    ->sortable()
                    ->default('-'),

                Tables\Columns\TextColumn::make('universitas')
                    ->label('Asal Kampus / Universitas')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                Tables\Columns\TextColumn::make('prodi')
                    ->label('Program Studi (Prodi)')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                Tables\Columns\TextColumn::make('total_mahasiswa')
                    ->label('Jumlah')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                Tables\Columns\TextColumn::make('daftar_nama')
                    ->label('Daftar Peserta & No. HP')
                    ->searchable()
                    ->wrap()
                    ->default('-'),
            ]);
    }
}
