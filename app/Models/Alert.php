<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $guarded = [];

    protected $casts = [
        'raw_json' => 'array',
        'received_at' => 'datetime',
        'allowed_ips' => 'array', // Redundant? No, thinking of WazuhSource on Alert? No.
    ];

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function source()
    {
        return $this->belongsTo(WazuhSource::class, 'wazuh_source_id');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function tags()
    {
        return $this->hasMany(AlertTag::class);
    }

    public function notes()
    {
        return $this->hasMany(AlertNote::class);
    }

    public function tickets()
    {
        return $this->belongsToMany(Ticket::class, 'ticket_alerts');
    }
}
