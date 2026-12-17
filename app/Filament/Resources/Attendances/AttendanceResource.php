<?php

namespace App\Filament\Resources\Attendances;

use App\Filament\Resources\Attendances\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

// Import dari paket Filament Excel (pxlrbt)
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Columns\Column;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Laporan Kehadiran';
    protected static ?string $modelLabel = 'Laporan Kehadiran';
    protected static ?string $pluralModelLabel = 'Laporan Kehadiran';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('user', function (Builder $query) {
            $query->whereIn('role', ['magang', 'magang_hub']);
        });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('user_id')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query) => $query->whereIn('role', ['magang', 'magang_hub'])
                    )
                    ->label('Peserta Magang')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\DatePicker::make('tanggal')->required(),
                Forms\Components\TimePicker::make('jam_masuk'),
                Forms\Components\TimePicker::make('mulai_istirahat')->label('Izin Keluar'),
                Forms\Components\TimePicker::make('selesai_istirahat')->label('Kembali Kantor'),
                Forms\Components\TimePicker::make('jam_pulang'),
                Forms\Components\Select::make('status_kehadiran')
                    ->options([
                        'WFO' => 'WFO (Kantor)',
                        'WFH' => 'WFH (Rumah)',
                        'Izin' => 'Izin',
                    ]),

                // Field Catatan Keterlambatan Masuk
                Forms\Components\Textarea::make('note')
                    ->label('Catatan / Alasan Keterlambatan')
                    ->placeholder('Catatan yang diisi oleh peserta magang saat terlambat...')
                    ->columnSpanFull(),

                // Field Laporan Kegiatan Harian Sebelum Pulang
                Forms\Components\Textarea::make('activity_note')
                    ->label('Catatan Kegiatan Harian')
                    ->placeholder('Laporan kegiatan yang dikerjakan peserta magang hari ini...')
                    ->columnSpanFull(),

                // File Bukti Kegiatan Harian
                Forms\Components\FileUpload::make('activity_proof')
                    ->label('File / Foto Bukti Kegiatan Harian')
                    ->disk('public')
                    ->columnSpanFull(),

                // Pratinjau Gambar Bukti WFH
                Forms\Components\FileUpload::make('bukti_wfh')
                    ->label('Pratinjau Bukti WFH / Izin')
                    ->disk('public')
                    ->image()
                    ->imagePreviewHeight('300')
                    ->columnSpanFull()
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Tombol Header Action: Export Excel Laporan Kehadiran
            ->headerActions([
                ExportAction::make()
                    ->label('Export Laporan Kehadiran (Excel)')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename('Laporan_Kehadiran_Peserta_Magang_' . date('Y-m-d'))
                            ->withColumns([
                                Column::make('user.name')->heading('Nama Peserta Magang'),
                                Column::make('user.universitas')->heading('Kampus'),
                                Column::make('tanggal')->heading('Tanggal'),
                                Column::make('jam_masuk')->heading('Jam Masuk'),
                                Column::make('mulai_istirahat')->heading('Izin Keluar'),
                                Column::make('selesai_istirahat')->heading('Kembali'),
                                Column::make('jam_pulang')->heading('Jam Pulang'),
                                Column::make('status_kehadiran')->heading('Status'),
                                Column::make('note')->heading('Catatan Telat'),
                                Column::make('activity_note')->heading('Kegiatan Harian'),
                            ]),
                    ]),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Peserta Magang')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.universitas')
                    ->label('Kampus')
                    ->badge(),
                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jam_masuk')
                    ->label('Masuk')
                    ->time('H:i')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('mulai_istirahat')
                    ->label('Izin Keluar')
                    ->time('H:i')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('selesai_istirahat')
                    ->label('Kembali')
                    ->time('H:i')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('jam_pulang')
                    ->label('Pulang')
                    ->time('H:i')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('status_kehadiran')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'WFO' => 'success',
                        'WFH' => 'warning',
                        'Izin' => 'danger',
                        default => 'gray',
                    }),

                // Kolom Catatan Keterlambatan
                Tables\Columns\TextColumn::make('note')
                    ->label('Catatan Telat')
                    ->placeholder('-')
                    ->wrap()
                    ->tooltip(fn ($record) => $record->note),

                // Kolom Kegiatan Harian Wajib Pulang
                Tables\Columns\TextColumn::make('activity_note')
                    ->label('Kegiatan Harian')
                    ->placeholder('-')
                    ->wrap()
                    ->tooltip(fn ($record) => $record->activity_note),

                // Kolom Bukti Kegiatan Harian (Modal Preview/Download)
                Tables\Columns\ImageColumn::make('activity_proof')
                    ->label('Bukti Kegiatan')
                    ->disk('public')
                    ->square()
                    ->height(50)
                    ->action(
                        Action::make('view_activity_proof')
                            ->modalHeading('Bukti / Laporan Kegiatan Harian')
                            ->modalContent(fn ($record) => $record->activity_proof
                                ? new HtmlString('
                                    <div class="flex flex-col items-center justify-center p-2 gap-3">
                                        <img src="' . asset('storage/' . $record->activity_proof) . '" class="max-w-full h-auto rounded-xl shadow-md border border-gray-200" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';">
                                        <div style="display:none;" class="text-center py-2">
                                            <p class="text-sm text-gray-600 mb-2">File ini berupa Dokumen (PDF/DOCX/ZIP).</p>
                                            <a href="' . asset('storage/' . $record->activity_proof) . '" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow transition">
                                                📥 Download / Buka File Dokumen
                                            </a>
                                        </div>
                                    </div>
                                ')
                                : new HtmlString('<p class="text-center text-gray-500 py-4">Tidak ada bukti kegiatan diunggah.</p>')
                            )
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                    ),

                // Kolom Gambar Bukti WFH (Klik untuk Pop-up Modal)
                Tables\Columns\ImageColumn::make('bukti_wfh')
                    ->label('Bukti WFH')
                    ->disk('public')
                    ->square()
                    ->height(50)
                    ->action(
                        Action::make('view_bukti')
                            ->modalHeading('Bukti WFH / Surat Izin')
                            ->modalContent(fn ($record) => $record->bukti_wfh
                                ? new HtmlString('
                                    <div class="flex justify-center p-2">
                                        <img src="' . asset('storage/' . $record->bukti_wfh) . '" class="max-w-full h-auto rounded-xl shadow-md border border-gray-200">
                                    </div>
                                ')
                                : new HtmlString('<p class="text-center text-gray-500 py-4">Tidak ada bukti diunggah.</p>')
                            )
                            ->modalSubmitAction(false)
                            ->modalCancelActionLabel('Tutup')
                    ),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                // Filter Status Kehadiran
                Tables\Filters\SelectFilter::make('status_kehadiran')
                    ->options([
                        'WFO' => 'WFO',
                        'WFH' => 'WFH',
                        'Izin' => 'Izin',
                    ]),

                // Filter Rentang Bulan & Tanggal
                Filter::make('tanggal_filter')
                    ->label('Filter Dari & Sampai Tanggal')
                    ->form([
                        DatePicker::make('dari_tanggal')->label('Dari Tanggal'),
                        DatePicker::make('sampai_tanggal')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),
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
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
