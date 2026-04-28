<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertNote extends Model
{
    protected $guarded = [];

    public function alert()
    {
        return $this->belongsTo(Alert::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
