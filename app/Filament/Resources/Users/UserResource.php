<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Database\Eloquent\Builder;

use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Columns\Column;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Data Peserta Magang';
    protected static ?string $modelLabel = 'Peserta Magang';
    protected static ?string $pluralModelLabel = 'Data Peserta Magang';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('role', ['magang', 'magang_hub']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required(),

                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required(),

                Forms\Components\TextInput::make('no_hp')
                    ->label('No. HP / WhatsApp')
                    ->tel()
                    ->placeholder('Contoh: 081234567890'),

                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),

                Forms\Components\Select::make('role')
                    ->label('Role')
                    ->options([
                        'admin' => 'Admin / Staf Ombudsman',
                        'magang' => 'Magang',
                        'magang_hub' => 'Magang Hub',
                    ])
                    ->default('magang')
                    ->required(),

                Forms\Components\TextInput::make('universitas')
                    ->label('Asal Kampus / Universitas')
                    ->placeholder('Contoh: Politeknik Hasnur'),

                Forms\Components\TextInput::make('prodi')
                    ->label('Program Studi (Prodi)')
                    ->placeholder('Contoh: D3 Teknik Informatika'),

                Forms\Components\TextInput::make('periode_magang')
                    ->label('Periode / Angkatan Magang')
                    ->placeholder('Contoh: 1 Juli 2026 - 30 Oktober 2026')
                    ->helperText('Gunakan format: Tanggal Bulan Tahun (contoh: 1 Juli 2026 - 30 Oktober 2026)')
                    ->datalist(fn () => User::whereIn('role', ['magang', 'magang_hub'])
                        ->whereNotNull('periode_magang')
                        ->where('periode_magang', '!=', '')
                        ->distinct()
                        ->pluck('periode_magang')
                        ->toArray()
                    ),

                Forms\Components\Select::make('shift')
                    ->label('Jadwal Magang')
                    ->options([
                        'Senin - Kamis (WFO) & Jumat (WFH)' => 'Senin - Kamis (WFO) & Jumat (WFH)',
                        'Senin - Selasa' => 'Hanya Senin - Selasa',
                        'Rabu - Kamis' => 'Hanya Rabu - Kamis',
                        'Shift Pagi' => 'Setiap Hari - Shift Pagi',
                        'Shift Siang' => 'Setiap Hari - Shift Siang',
                    ])
                    ->default('Senin - Kamis (WFO) & Jumat (WFH)')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->headerActions([
                ExportAction::make()
                    ->label('Export Data Magang (Excel)')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename('Data_Peserta_Magang_' . date('Y-m-d'))
                            ->withColumns([
                                Column::make('name')->heading('Nama Lengkap'),
                                Column::make('email')->heading('Email'),
                                Column::make('no_hp')->heading('No. HP / WhatsApp'),
                                Column::make('universitas')->heading('Asal Kampus'),
                                Column::make('prodi')->heading('Program Studi'),
                                Column::make('periode_magang')->heading('Periode Magang'),
                                Column::make('shift')->heading('Jadwal Magang'),
                                Column::make('role')->heading('Role'),
                            ]),
                    ]),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('email')->searchable(),
                Tables\Columns\TextColumn::make('no_hp')->label('No. HP')->searchable()->default('-'),
                Tables\Columns\TextColumn::make('universitas')->label('Kampus')->searchable()->badge(),
                Tables\Columns\TextColumn::make('prodi')->label('Prodi')->searchable()->default('-'),
                Tables\Columns\TextColumn::make('periode_magang')
                    ->label('Periode Magang')
                    ->searchable()
                    ->badge()
                    ->color('warning')
                    ->default('-'),
                Tables\Columns\TextColumn::make('shift')->label('Jadwal')->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Senin - Kamis (WFO) & Jumat (WFH)' => 'success',
                        'Senin - Selasa' => 'info',
                        'Rabu - Kamis' => 'warning',
                        'Shift Pagi' => 'primary',
                        'Shift Siang' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'admin' => 'Admin / Staf Ombudsman',
                        'magang' => 'Magang',
                        'magang_hub' => 'Magang Hub',
                        default => $state ?? '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'admin' => 'danger',
                        'magang' => 'success',
                        'magang_hub' => 'info',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Jenis Magang')
                    ->options([
                        'magang' => 'Magang',
                        'magang_hub' => 'Magang Hub',
                    ]),

                Tables\Filters\SelectFilter::make('tanggal_magang')
                    ->label('Filter Tanggal Magang')
                    ->searchable()
                    ->options(function () {
                        $tanggal = [];
                        for ($d = 1; $d <= 31; $d++) {
                            $tanggal[(string) $d] = (string) $d;
                        }
                        return $tanggal;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn (Builder $query, $tgl): Builder => $query->whereRaw(
                                "periode_magang REGEXP ?",
                                ["(^|[^0-9]){$tgl}([^0-9]|$)"]
                            )
                        );
                    }),

                Tables\Filters\SelectFilter::make('bulan_magang')
                    ->label('Filter Bulan Magang')
                    ->searchable()
                    ->options([
                        'Januari'   => 'Januari',
                        'Februari'  => 'Februari',
                        'Maret'     => 'Maret',
                        'April'     => 'April',
                        'Mei'       => 'Mei',
                        'Juni'      => 'Juni',
                        'Juli'      => 'Juli',
                        'Agustus'   => 'Agustus',
                        'September' => 'September',
                        'Oktober'   => 'Oktober',
                        'November'  => 'November',
                        'Desember'  => 'Desember',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn (Builder $query, $bulan): Builder => $query->where('periode_magang', 'like', "%{$bulan}%")
                        );
                    }),

                Tables\Filters\SelectFilter::make('tahun_magang')
                    ->label('Filter Tahun Magang')
                    ->options(function () {
                        $tahunSekarang = (int) date('Y');
                        $daftarTahun = [];
                        for ($t = $tahunSekarang + 1; $t >= 2025; $t--) {
                            $daftarTahun[(string) $t] = (string) $t;
                        }
                        return $daftarTahun;
                    })
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['value'],
                            fn (Builder $query, $tahun): Builder => $query->where('periode_magang', 'like', "%{$tahun}%")
                        );
                    }),

                Tables\Filters\SelectFilter::make('universitas')
                    ->label('Filter Kampus')
                    ->searchable()
                    ->preload()
                    ->options(fn () => User::whereIn('role', ['magang', 'magang_hub'])
                        ->whereNotNull('universitas')
                        ->where('universitas', '!=', '')
                        ->distinct()
                        ->orderBy('universitas', 'asc')
                        ->pluck('universitas', 'universitas')
                        ->toArray()
                    ),

                Tables\Filters\SelectFilter::make('shift')
                    ->label('Filter Jadwal')
                    ->options([
                        'Senin - Kamis (WFO) & Jumat (WFH)' => 'Senin - Kamis (WFO) & Jumat (WFH)',
                        'Senin - Selasa' => 'Hanya Senin - Selasa',
                        'Rabu - Kamis' => 'Hanya Rabu - Kamis',
                        'Shift Pagi' => 'Setiap Hari - Shift Pagi',
                        'Shift Siang' => 'Setiap Hari - Shift Siang',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make()->label('Export Terpilih ke Excel'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
