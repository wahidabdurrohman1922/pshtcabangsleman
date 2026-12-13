<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'is_sensitive',
    ];

    protected function casts(): array
    {
        return [
            'is_sensitive' => 'boolean',
        ];
    }

    /**
     * Mengambil nilai konfigurasi.
     */
    public static function getValue(
        string $key,
        mixed $default = null
    ): mixed {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        $value = $setting->value;

        if ($setting->is_sensitive && $value !== null) {
            try {
                $value = Crypt::decryptString($value);
            } catch (\Throwable $e) {
                return $default;
            }
        }

        return match ($setting->type) {
            'boolean' => filter_var(
                $value,
                FILTER_VALIDATE_BOOLEAN
            ),
            'integer' => (int) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }

    /**
     * Menyimpan atau memperbarui konfigurasi.
     */
    public static function setValue(
        string $group,
        string $key,
        mixed $value,
        string $type = 'string',
        bool $isSensitive = false
    ): self {
        if ($type === 'json') {
            $value = json_encode(
                $value,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
        } elseif ($type === 'boolean') {
            $value = $value ? '1' : '0';
        } else {
            $value = (string) $value;
        }

        if ($isSensitive && $value !== '') {
            $value = Crypt::encryptString($value);
        }

        return static::updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $value,
                'type' => $type,
                'is_sensitive' => $isSensitive,
            ]
        );
    }
}
