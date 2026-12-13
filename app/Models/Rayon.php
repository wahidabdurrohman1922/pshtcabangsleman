<?php

namespace App\Models;

use App\Models\Student;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    protected $fillable = [
        'organizational_unit_id',
        'rayon_code',
        'rayon_name',
        'chairperson',
        'phone',
        'email',
        'logo_path',
        'address',
        'status',
    ];

    public function organizationalUnit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'rayon_id');
    }
}