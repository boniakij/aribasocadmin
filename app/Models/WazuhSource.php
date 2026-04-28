<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WazuhSource extends Model
{
    protected $fillable = [
        'name',
        'status', // active, inactive
        'api_key_hash',
        'allowed_ips',
    ];

    protected $casts = [
        'allowed_ips' => 'array',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
