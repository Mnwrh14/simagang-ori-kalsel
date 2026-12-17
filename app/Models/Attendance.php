<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tanggal',
    'jam_masuk',
    'jam_pulang',
    'mulai_istirahat',
    'selesai_istirahat',
    'status_kehadiran',
    'note',
    'activity_note',  // Tambahan
    'activity_proof',
    'bukti_wfh',
])]
class Attendance extends Model
{
    use HasFactory;

    /**
     * Relasi: 1 Data Absen milik 1 User (Mahasiswa)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
