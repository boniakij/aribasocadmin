<?php

namespace App\Services;

use App\Models\UserActivity;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log user activity
     */
    public static function log(
        int $userId,
        string $activityType,
        ?string $description = null
    ): UserActivity {
        return UserActivity::create([
            'user_id' => $userId,
            'activity_type' => $activityType,
            'description' => $description,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * Log login activity
     */
    public static function logLogin(int $userId): UserActivity
    {
        return self::log($userId, 'login', 'User logged in');
    }

    /**
     * Log logout activity
     */
    public static function logLogout(int $userId): UserActivity
    {
        return self::log($userId, 'logout', 'User logged out');
    }

    /**
     * Log profile update
     */
    public static function logProfileUpdate(int $userId, array $changes): UserActivity
    {
        $description = 'Updated: ' . implode(', ', array_keys($changes));
        return self::log($userId, 'profile_update', $description);
    }

    /**
     * Log password change
     */
    public static function logPasswordChange(int $userId): UserActivity
    {
        return self::log($userId, 'password_change', 'Password changed');
    }
}
