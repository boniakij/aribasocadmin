<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivity extends Model
{
    protected $fillable = [
        'user_id',
        'activity_type',
        'description',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the user that owns the activity
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get activity icon based on type
     */
    public function getIconAttribute(): string
    {
        return match ($this->activity_type) {
            'login' => '🔓',
            'logout' => '🔒',
            'profile_update' => '✏️',
            'password_change' => '🔑',
            default => '📝',
        };
    }

    /**
     * Get activity color based on type
     */
    public function getColorAttribute(): string
    {
        return match ($this->activity_type) {
            'login' => 'green',
            'logout' => 'gray',
            'profile_update' => 'blue',
            'password_change' => 'orange',
            default => 'slate',
        };
    }
}
