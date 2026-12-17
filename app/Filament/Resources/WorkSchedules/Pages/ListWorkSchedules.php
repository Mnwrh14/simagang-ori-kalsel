<?php

namespace App\Filament\Resources\WorkSchedules\Pages;

use App\Filament\Resources\WorkSchedules\WorkScheduleResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;
use Filament\Forms;

class ListWorkSchedules extends ListRecords
{
    protected static string $resource = WorkScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Skema Jam Kerja')
                ->form([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Skema / Segmen')
                        ->placeholder('Contoh: Masa Karhutla, Bulan Ramadhan')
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
        ];
    }
}
