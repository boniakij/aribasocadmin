<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'profile_picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get user's activities
     */
    public function activities()
    {
        return $this->hasMany(\App\Models\UserActivity::class);
    }

    /**
     * Get user's chat messages
     */
    public function chatMessages()
    {
        return $this->hasMany(\App\Models\ChatMessage::class); // Existing AI Chatbot
    }

    public function conversations()
    {
        return $this->belongsToMany(\App\Models\Chat\Conversation::class, 'conversation_participants')
            ->withPivot(['role', 'last_read_at', 'muted_until'])
            ->withTimestamps();
    }
}
