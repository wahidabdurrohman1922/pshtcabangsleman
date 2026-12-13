<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\AttendanceRecord;
use App\Models\StudentEcardToken;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'organizational_unit_id',
        'rayon_id',
        'academic_period_id',
        'current_level_id',
        'nis',
        'nik',
        'weton',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'religion',
        'education',
        'occupation',
        'phone',
        'email',
        'address',
        'village',
        'district',
        'regency',
        'province',
        'photo_path',
        'photo_disk',
        'recommendation_document_path',
        'recommendation_document_disk',
        'status',
        'profile_completed_at',
    ];

    protected $hidden = ['nik'];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'profile_completed_at' => 'datetime',
        ];
    }

    public function attendanceRecords(): HasMany
    {
    return $this->hasMany(AttendanceRecord::class);
    }

    public function ecardTokens(): HasMany
    {
    return $this->hasMany(StudentEcardToken::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organizationalUnit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    public function currentLevel(): BelongsTo
    {
        return $this->belongsTo(Level::class, 'current_level_id');
    }

    public function levelHistories(): HasMany
    {
        return $this->hasMany(StudentLevelHistory::class);
    }

    public function jurusanHistories(): HasMany
    {
        return $this->hasMany(StudentJurusanHistory::class);
    }

    /**
 * #RELASI pengajuan UKT Sabuk siswa PSHT
 */
public function promotionRequests(): HasMany
{
    return $this->hasMany(PromotionRequest::class);
}
}
