<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])->latest();

        //  Filter by User / Causer
        if ($request->filled('user_id')) {
            $query->where('causer_id', $request->user_id);
        }

        //  Filter by Event (created, updated, deleted, login)
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        //  Filter by Log Name
        if ($request->filled('log_name')) {
            $query->where('log_name', $request->log_name);
        }

        //  Filter by Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->date_from));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->date_to));
        }

        //  Keyword Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('log_name', 'like', "%{$search}%")
                  ->orWhere('event', 'like', "%{$search}%")
                  ->orWhereHasMorph('causer', [User::class], function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Statistics Summary
        $stats = [
            'total'   => Activity::count(),
            'created' => Activity::where('event', 'created')->count(),
            'updated' => Activity::where('event', 'updated')->count(),
            'deleted' => Activity::where('event', 'deleted')->count(),
        ];

        $activities = $query->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $logNames = Activity::distinct()->whereNotNull('log_name')->pluck('log_name');

        return view('activity_log.index', compact('activities', 'users', 'logNames', 'stats'));
    }

    
    // Show raw details/diff for a specific activity record (AJAX modal).
    public function show($id)
    {
        $activity = Activity::with(['causer', 'subject'])->findOrFail($id);

        $properties = $activity->properties ? $activity->properties->toArray() : [];
        $attributes = $properties['attributes'] ?? [];
        $old = $properties['old'] ?? [];

        return response()->json([
            'success'     => true,
            'id'          => $activity->id,
            'description' => $activity->description,
            'log_name'    => $activity->log_name,
            'event'       => $activity->event,
            'causer'      => $activity->causer ? $activity->causer->name . ' (' . $activity->causer->email . ')' : 'System / Automated',
            'subject'     => $activity->subject_type ? class_basename($activity->subject_type) . ' #' . $activity->subject_id : 'N/A',
            'created_at'  => $activity->created_at->format('d M Y, h:i:s A'),
            'attributes'  => $attributes,
            'old'         => $old,
            'properties'  => $properties,
        ]);
    }
}
