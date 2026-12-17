<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'max_jam_masuk',
        'jam_pulang_minimal',
        'is_active',
    ];

    /**
     * Helper untuk mengambil skema jam kerja yang sedang aktif
     */
    public static function getActiveSchedule(): self
    {
        return self::where('is_active', true)->first() ?? self::first() ?? new self([
            'name' => 'Default',
            'max_jam_masuk' => '08:30:00',
            'jam_pulang_minimal' => '16:00:00',
        ]);
    }
}
