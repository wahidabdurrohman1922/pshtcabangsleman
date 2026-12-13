<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentEcardSetting extends Model
{
    protected $fillable = [
        'design_name',
        'primary_color',
        'secondary_color',
        'background_path',
        'logo_path',
        'card_orientation',
        'custom_config',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'custom_config' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
