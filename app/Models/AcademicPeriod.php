<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicPeriod extends Model
{
    protected $fillable = [
        'period_name',
        'start_date',
        'end_date',
        'age_cutoff_date',
        'is_active',
        'notes',

        // Informasi kalender Hijriah
        'hijri_year_start',
        'hijri_year_end',
        'predicted_start_date',
        'predicted_end_date',

        // Konfirmasi tanggal resmi
        'official_date_confirmed',
        'confirmed_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'age_cutoff_date' => 'date',

            'predicted_start_date' => 'date',
            'predicted_end_date' => 'date',

            'hijri_year_start' => 'integer',
            'hijri_year_end' => 'integer',

            'is_active' => 'boolean',
            'official_date_confirmed' => 'boolean',
        ];
    }

    // Relasi periode dengan data siswa
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    // Admin Cabang yang mengonfirmasi tanggal resmi
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}