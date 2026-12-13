<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


#[Fillable([
    'name',
    'email',
    'password',
    'username',
    'display_name',
    'phone',
    'photo_path',
    'role_id',
    'status',
])]

#[Hidden([
    'password',
    'remember_token',
])]

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Konversi tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Relasi akun dengan Role.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

        public function openedAttendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class, 'opened_by');
    }

    public function closedAttendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class, 'closed_by');
    }

    public function scannedAttendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'scanned_by');
    }

    public function issuedEcardTokens(): HasMany
    {
        return $this->hasMany(StudentEcardToken::class, 'issued_by');
    }


    public function updatedEcardSettings(): HasMany
    {
        return $this->hasMany(StudentEcardSetting::class, 'updated_by');
    }


    /**
     * Relasi akun dengan penugasan wilayah.
     */
    public function unitAssignment(): HasOne
    {
        return $this->hasOne(UserUnitAssignment::class);
    }

    /**
     * Relasi akun dengan profil siswa.
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Pengajuan kenaikan tingkat yang dibuat pengguna.
     */
    public function promotionRequestsSubmitted(): HasMany
    {
        return $this->hasMany(
            PromotionRequest::class,
            'submitted_by'
        );
    }

    /**
     * Pengajuan kenaikan tingkat yang diverifikasi pengguna.
     */
    public function promotionRequestsVerified(): HasMany
    {
        return $this->hasMany(
            PromotionRequest::class,
            'verified_by'
        );
    }

    /**
     * Pengajuan kenaikan tingkat yang disetujui pengguna.
     */
    public function promotionRequestsApproved(): HasMany
    {
        return $this->hasMany(
            PromotionRequest::class,
            'approved_by'
        );
    }

    /**
     * Memeriksa apakah pengguna memiliki role tertentu.
     */
    public function hasRole(string|array $roles): bool
    {
        $roleName = $this->role?->name;

        if (!$roleName) {
            return false;
        }

        return in_array($roleName, (array) $roles, true);
    }

    /**
     * Memeriksa apakah akun merupakan Admin Cabang.
     */
    public function isAdminCabang(): bool
    {
        return $this->hasRole('admin_cabang');
    }

    /**
     * Memeriksa apakah akun merupakan Admin Ranting.
     */
    public function isAdminRanting(): bool
    {
        return $this->hasRole('admin_ranting');
    }
}