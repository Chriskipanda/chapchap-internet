<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Get all activity logs with filtering
     */
    public function index(Request $request): JsonResponse
    {
        $query = ActivityLog::with('actor')->recent();

        // Filter by action
        if ($request->has('action')) {
            $query->where('action', $request->query('action'));
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        // Filter by actor type
        if ($request->has('actor_type')) {
            $query->where('actor_type', $request->query('actor_type'));
        }

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->betweenDates(
                $request->query('start_date'),
                $request->query('end_date')
            );
        }

        $perPage = $request->query('per_page', 50);
        $activities = $query->paginate($perPage);

        return response()->json([
            'activities' => $activities,
        ], 200);
    }

    /**
     * Get activity summary
     */
    public function summary(Request $request): JsonResponse
    {
        $days = $request->query('days', 7);
        $startDate = now()->subDays($days)->startOfDay();

        $summary = ActivityLog::where('created_at', '>=', $startDate)
            ->selectRaw('action')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as successful')
            ->selectRaw('SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed')
            ->groupBy('action')
            ->orderByDesc('count')
            ->get();

        return response()->json([
            'activity_summary' => $summary,
        ], 200);
    }

    /**
     * Get recent activities for a specific actor
     */
    public function actorActivities(Request $request): JsonResponse
    {
        $actorType = $request->query('actor_type'); // 'App\Models\Admin' or 'App\Models\Customer'
        $actorId = $request->query('actor_id');
        $limit = $request->query('limit', 50);

        if (!$actorType || !$actorId) {
            return response()->json(['message' => 'actor_type and actor_id are required'], 400);
        }

        $activities = ActivityLog::where('actor_type', $actorType)
            ->where('actor_id', $actorId)
            ->recent()
            ->limit($limit)
            ->get();

        return response()->json([
            'activities' => $activities,
        ], 200);
    }

    /**
     * Get activity details
     */
    public function show($id): JsonResponse
    {
        $activity = ActivityLog::with('actor')->findOrFail($id);

        return response()->json([
            'activity' => $activity,
        ], 200);
    }

    /**
     * Export activities (CSV format)
     */
    public function export(Request $request)
    {
        $query = ActivityLog::recent();

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->betweenDates(
                $request->query('start_date'),
                $request->query('end_date')
            );
        }

        $activities = $query->get();

        $filename = 'activities_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://memory', 'w');

        // Header
        fputcsv($handle, [
            'ID', 'Action', 'Actor Type', 'Actor ID', 'Entity Type', 'Entity ID',
            'Description', 'Status', 'IP Address', 'Created At'
        ]);

        // Data
        foreach ($activities as $activity) {
            fputcsv($handle, [
                $activity->id,
                $activity->action,
                $activity->actor_type,
                $activity->actor_id,
                $activity->entity_type,
                $activity->entity_id,
                $activity->description,
                $activity->status,
                $activity->ip_address,
                $activity->created_at,
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
