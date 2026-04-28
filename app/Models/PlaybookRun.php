<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaybookRun extends Model
{
    protected $guarded = [];

    protected $casts = [
        'logs_json' => 'array',
    ];

    public function playbook()
    {
        return $this->belongsTo(Playbook::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
