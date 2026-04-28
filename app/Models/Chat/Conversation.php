<?php

namespace App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type', // direct, group, ticket, alert
        'title',
        'created_by',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // --- Relationships ---

    // Participants
    public function participants()
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    // Users (via participants)
    public function users()
    {
        return $this->belongsToMany(User::class, 'conversation_participants')
            ->withPivot(['role', 'last_read_at', 'muted_until', 'id']) // Include pivot fields
            ->withTimestamps();
    }

    // Messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Latest Message (Helper)
    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    // Creator
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // --- Scopes ---

    public function scopeDirect($query)
    {
        return $query->where('type', 'direct');
    }

    public function scopeGroups($query)
    {
        return $query->where('type', 'group');
    }

    // Accessor for Ticket ID from metadata
    public function getTicketIdAttribute()
    {
        return $this->metadata['ticket_id'] ?? null;
    }

    // Pseudo-relationship for Ticket
    // Note: Since it's in JSON, we can't do a true BelongsTo easily without a virtual column or just manual fetch.
    // For now, let's just use a helper accessor that fetches it if needed, or we rely on the Controller to load it.
    // Actually, let's keep it simple: Controller will look at type='ticket' and metadata['ticket_id'] and fetch context.
}
