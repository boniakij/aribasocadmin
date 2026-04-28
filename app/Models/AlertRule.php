<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class AlertRule extends Model
{
    protected $guarded = [];

    protected $casts = [
        'match_json' => 'array',
        'action_json' => 'array',
        'enabled' => 'boolean',
    ];
}
