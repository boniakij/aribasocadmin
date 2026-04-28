<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Observable extends Model
{
    protected $fillable = [
        'ticket_id',
        'alert_id',
        'type',
        'value',
        'reputation_score',
        'source',
        'meta_data'
    ];

    protected $casts = [
        'meta_data' => 'array',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
