<?php

namespace App\Http\Controllers;

use App\Models\UserActivity;
use Illuminate\Http\Request;

class UserActivityController extends Controller
{
    /**
     * Display user's activity log
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin can view all activities, users see only their own
        $query = UserActivity::with('user');

        if (!$user->hasRole(['SOC_ADMIN', 'MANAGER'])) {
            $query->where('user_id', $user->id);
        }

        $activities = $query->latest()
            ->paginate(20);

        return view('activities.index', compact('activities'));
    }

    /**
     * Get activities for specific user (Admin only)
     */
    public function userActivities(Request $request, int $userId)
    {
        $this->authorize('viewAny', UserActivity::class);

        $activities = UserActivity::where('user_id', $userId)
            ->latest()
            ->limit(10)
            ->get();

        return response()->json([
            'activities' => $activities,
        ]);
    }
}
