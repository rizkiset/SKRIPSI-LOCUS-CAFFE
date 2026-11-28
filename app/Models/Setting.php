<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Ambil nilai setting berdasarkan key dengan nilai default
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting && $setting->value !== null ? $setting->value : $default;
    }

    /**
     * Simpan atau perbarui setting berdasarkan key
     */
    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Ambil seluruh setting dalam bentuk array [key => value]
     */
    public static function getAllKeyed(): array
    {
        return static::pluck('value', 'key')->toArray();
    }
}