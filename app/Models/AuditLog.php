<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    /**
     * Tabel database yang digunakan.
     */
    protected $table = 'audit_logs';

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'user_id',
        'action',
        'target_type',
        'target_id',
        'changes',
        'ip_address',
        'outcome',
        'created_at',
    ];

    /**
     * Audit log tidak menggunakan updated_at.
     */
    public $timestamps = false;

    /**
     * Konversi tipe data.
     */
    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke pengguna yang melakukan aktivitas.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
