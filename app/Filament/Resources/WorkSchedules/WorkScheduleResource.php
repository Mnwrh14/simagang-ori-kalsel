<?php

namespace App\Filament\Resources\WorkSchedules;

use App\Filament\Resources\WorkSchedules\Pages;
use App\Models\WorkSchedule;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Support\Enums\FontWeight;

class WorkScheduleResource extends Resource
{
    protected static ?string $model = WorkSchedule::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationLabel = 'Skema Jam Kerja';
    protected static ?string $modelLabel = 'Skema Jam Kerja';
    protected static ?string $pluralModelLabel = 'Skema Jam Kerja';

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Skema / Segmen')
                    ->weight(FontWeight::Medium),

                Tables\Columns\TextColumn::make('max_jam_masuk')
                    ->label('Batas Jam Masuk')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('jam_pulang_minimal')
                    ->label('Jam Minimal Pulang')
                    ->badge()
                    ->color('info'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean(),
            ])
            ->actions([
                // Tombol Aktifkan Skema Ini
                Action::make('activate')
                    ->label('Aktifkan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->hidden(fn (WorkSchedule $record): bool => $record->is_active)
                    ->action(function (WorkSchedule $record) {
                        WorkSchedule::query()->update(['is_active' => false]);
                        $record->update(['is_active' => true]);
                    }),

                EditAction::make()
                    ->label('Ubah')
                    ->form([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Skema / Segmen')
                            ->required(),

                        Forms\Components\TimePicker::make('max_jam_masuk')
                            ->label('Batas Jam Masuk Tepat Waktu')
                            ->required()
                            ->seconds(false),

                        Forms\Components\TimePicker::make('jam_pulang_minimal')
                            ->label('Jam Minimal Absen Pulang')
                            ->required()
                            ->seconds(false),
                    ]),

                DeleteAction::make()
                    ->label('Hapus')
                    ->hidden(fn (WorkSchedule $record): bool => $record->is_active),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkSchedules::route('/'),
        ];
    }
}
