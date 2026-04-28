<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    // Status Constants
    public const STATUS_NEW = 'new';
    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_INVESTIGATION = 'investigation';
    public const STATUS_CONTAINMENT = 'containment';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_FALSE_POSITIVE = 'false_positive';
    public const STATUS_EXPIRED = 'expired';

    // Severity Constants
    public const SEVERITY_LOW = 'low';
    public const SEVERITY_MEDIUM = 'medium';
    public const SEVERITY_HIGH = 'high';
    public const SEVERITY_CRITICAL = 'critical';

    protected $casts = [
        'sla_due_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function alerts()
    {
        return $this->belongsToMany(Alert::class, 'ticket_alerts');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    public function activities()
    {
        return $this->hasMany(TicketActivity::class);
    }

    public function playbookRuns()
    {
        return $this->hasMany(PlaybookRun::class);
    }

    public function artifacts()
    {
        return $this->hasMany(TicketArtifact::class);
    }

    public function observables()
    {
        return $this->hasMany(Observable::class);
    }

    // --- Helpers ---

    public static function determineSlaDuration(string $severity): int
    {
        return match ($severity) {
            self::SEVERITY_CRITICAL => 4,   // 4 Hours
            self::SEVERITY_HIGH => 8,       // 8 Hours
            self::SEVERITY_MEDIUM => 24,    // 24 Hours
            default => 72,                  // 72 Hours (Low)
        };
    }

    public static function calculateSlaDueAt(string $severity)
    {
        return now()->addHours(self::determineSlaDuration($severity));
    }

    // --- Scopes ---

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            self::STATUS_NEW,
            self::STATUS_ASSIGNED,
            self::STATUS_INVESTIGATION,
            self::STATUS_CONTAINMENT
        ]);
    }

    public function scopeBreached($query)
    {
        return $query->open()
            ->where('sla_due_at', '<', now());
    }
}
