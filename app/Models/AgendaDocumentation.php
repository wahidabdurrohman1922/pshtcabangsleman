<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgendaDocumentation extends Model
{
    protected $fillable = ['agenda_id', 'file_path', 'caption'];

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class);
    }
}
