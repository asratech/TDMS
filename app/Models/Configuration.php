<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuration extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'description',
        'type',
        'category'
    ];

    public static function getValue($key, $default = null)
    {
        $config = self::where('key', $key)->first();
        if (!$config) {
            return $default;
        }

        switch ($config->type) {
            case 'boolean':
                return filter_var($config->value, FILTER_VALIDATE_BOOLEAN);
            case 'number':
                return is_numeric($config->value) ? (float) $config->value : $default;
            case 'json':
                return json_decode($config->value, true) ?: $default;
            default:
                return $config->value;
        }
    }

    public static function setValue($key, $value, $description = null, $type = 'string')
    {
        // Handle null values - convert to empty string
        $value = $value ?? '';

        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
                'description' => $description,
                'type' => $type
            ]
        );
    }

    public static function getByCategory($category)
    {
        return self::where('category', $category)->get();
    }

    public static function getCategories()
    {
        return [
            'company' => 'Pengaturan Perusahaan',
            'email' => 'Email & SMTP',
            'onesender' => 'WhatsApp OneSender',
            'waha' => 'WhatsApp WAHA',
            '2fa' => 'Autentikasi 2FA',
            'security' => 'Keamanan',
            'notification' => 'Notifikasi',
            'loan' => 'Pengaturan Peminjaman',
            'backup' => 'Backup & Restore',
            'system' => 'Sistem'
        ];
    }
}
