<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActiveAlarm extends Model
{
    protected $guarded = [];

    protected $casts = [
        'triggered_at' => 'datetime',
        'stopped_at' => 'datetime',
    ];

    public function stopper()
    {
        return $this->belongsTo(User::class, 'stopped_by');
    }
}
