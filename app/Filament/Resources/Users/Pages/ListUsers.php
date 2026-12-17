<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Peserta Magang'),

            Action::make('importExcel')
                ->label('Import Excel')
                ->color('success')
                ->icon('heroicon-o-document-arrow-up')
                ->form([
                    FileUpload::make('file')
                        ->label('Pilih File Excel (.xlsx / .csv)')
                        ->disk('public')
                        ->directory('imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->required(),
                ])
                ->action(function (array $data) {
                    $filePath = storage_path('app/public/' . $data['file']);

                    if (($handle = fopen($filePath, 'r')) !== false) {
                        $header = fgetcsv($handle, 1000, ',');

                        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                            if (!empty($row[0]) && !empty($row[1])) {
                                User::updateOrCreate(
                                    ['email' => trim($row[1])],
                                    [
                                        'name'           => trim($row[0]),
                                        'no_hp'          => !empty($row[2]) ? trim($row[2]) : null,
                                        'universitas'    => $row[2] ?? 'Politeknik Hasnur',
                                        'prodi'          => $row[3] ?? null,
                                        'periode_magang' => $row[4] ?? null,
                                        'shift'          => $row[5] ?? 'Senin - Kamis (WFO) & Jumat (WFH)',
                                        'password'       => Hash::make(!empty($row[6]) ? trim($row[6]) : 'password'),
                                        'role'           => 'magang',
                                    ]
                                );
                            }
                        }
                        fclose($handle);
                    }

                    Notification::make()
                        ->title('Berhasil Import Data!')
                        ->body('Data anak magang dari file Excel telah sukses dimasukkan.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
