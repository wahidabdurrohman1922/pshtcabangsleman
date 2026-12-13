<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agenda extends Model
{
    protected $fillable = [
        'title', 'poster_path', 'category', 'start_date',
        'start_time', 'end_time', 'location', 'person_in_charge',
        'description', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date'];
    }

    public function attendanceSessions(): HasMany
    {
    return $this->hasMany(AttendanceSession::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documentations(): HasMany
    {
        return $this->hasMany(AgendaDocumentation::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'terbit');
    }

    public function scopeVisibleOnCalendar($query)
    {
        return $query->where('status', 'terbit');
    }
}
