<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    /**
     * Display the activity log viewer.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = ActivityLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        // Filter by event type
        if ($event = $request->query('event')) {
            $query->where('event', $event);
        }

        // Filter by subject type
        if ($subjectType = $request->query('subject_type')) {
            $query->where('subject_type', $subjectType);
        }

        // Filter by date range
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->paginate(25)->withQueryString();

        // Counts for the stats bar
        $totalLogs     = ActivityLog::where('user_id', $user->id)->count();
        $todayLogs     = ActivityLog::where('user_id', $user->id)
                            ->whereDate('created_at', today())->count();

        return view('dashboard.logs', compact('logs', 'totalLogs', 'todayLogs'));
    }
}
