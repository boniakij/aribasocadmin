<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlarmConfiguration extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_loop' => 'boolean',
        'levels' => 'array',
        'allowed_roles' => 'array',
    ];

    // Singleton helper
    public static function settings()
    {
        return self::firstOrCreate(['id' => 1], [
            'is_enabled' => false,
            'levels' => ['critical'], // Default
            'volume' => 80,
            'is_loop' => true,
            'allowed_roles' => ['SOC_ADMIN', 'MANAGER', 'ANALYST'],
        ]);
    }
}
