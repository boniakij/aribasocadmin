<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playbook extends Model
{
    protected $guarded = [];

    protected $casts = [
        'trigger_json' => 'array',
        'actions_json' => 'array',
        'enabled' => 'boolean',
    ];

    public function runs()
    {
        return $this->hasMany(PlaybookRun::class);
    }
}
