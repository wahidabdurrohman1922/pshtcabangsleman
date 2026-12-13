<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationalUnit extends Model
{
    protected $fillable = [
        'unit_code',
        'unit_name',
        'unit_type',
        'chairperson',
        'phone',
        'email',
        'logo_path',
        'address',
        'status',
    ];

    /**
     * Satu Ranting dapat memiliki banyak Rayon.
     */
    public function rayons(): HasMany
    {
        return $this->hasMany(Rayon::class);
    }

    /**
     * Unit organisasi memiliki banyak siswa.
     */
    public function students(): HasMany
    {
        return $this->hasMany(
            Student::class,
            'organizational_unit_id'
        );
    }

    public function isRanting(): bool
    {
        return $this->unit_type === 'RANTING';
    }
    public function isKomisariat(): bool
    {
        return $this->unit_type === 'KOMISARIAT';
    }
}