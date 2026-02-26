<?php

namespace App\Http\Controllers\Api;

use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $activities = Activity::when($user->role !== 'admin', function ($query) use ($user) {
            $query->where('user_email', $user->email)
                  ->orWhere('visibility', 'all');
        })->orderBy('timestamp', 'desc')->get();

        return response()->json($activities);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $activity = Activity::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role,
            'user_email' => $user->email,
            'description' => $request->description,
            'visibility' => $this->determineVisibility($request->description, $user->role)
        ]);

        return response()->json(['success' => true, 'activity' => $activity]);
    }

    public function clearAll(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['error' => 'You cannot do this'], 403);
        }

        Activity::truncate();
        return response()->json(['success' => true]);
    }

    private function determineVisibility($description, $role)
    {
        $sensitiveKeywords = ['staff', 'admin', 'password', 'permission', 'delete', 'account'];
        
        foreach ($sensitiveKeywords as $keyword) {
            if (stripos($description, $keyword) !== false) {
                return 'admin-only';
            }
        }
        
        return 'all';
    }
}
