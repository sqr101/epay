<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ECedulaPostingLogs;
use App\Models\EtracsPostingLogs;

class ActivityLogController extends Controller
{
    //
    /**
     * Display a listing of activity logs.
     */
    public function index(Request $request)
    {
        // Optional filters
        $query = ActivityLog::query();

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        if ($request->has(['start_date', 'end_date'])) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        // Paginate results
        $logs = $query->latest()->paginate(20);

        return response()->json($logs);
    }

    /**
     * Display a single activity log.
     */
    public function show($id)
    {
        $log = ActivityLog::findOrFail($id);
        return response()->json($log);
    }

    public function getEtracsPostingLogs()
    {
        $logs = EtracsPostingLogs::latest()->paginate(20);
        return response()->json($logs);
    }

    public function searchData(Request $rq)
    {
        $log = ActivityLog::where('details', 'like', "%{$rq->key}%")
            ->orWhere('details', 'like', "%{$rq->key}%")
            ->orWhere('user_id', 'like', "%{$rq->key}%")
            ->take(5)
            ->get();
        return response()->json($log);
    }


    public function getEcedulaPostingLogs(Request $request)
    {
        $request->validate([
            'id'                => ['nullable', 'integer'],
            'payment_id'        => ['nullable', 'integer'],
            'request_response'  => ['nullable', 'string'],
            'payload'           => ['nullable', 'string'],
        ]);

        $query = ECedulaPostingLogs::query();

        // Apply filters if provided (exact matches by default)
        if ($request->filled('id')) {
            $query->where('id', $request->integer('id'));
        }
        if ($request->filled('payment_id')) {
            $query->where('payment_id', $request->integer('payment_id'));
        }
        if ($request->filled('request_response')) {
            $query->where('request_response', 'like', "%{$request->string('request_response')}%");
        }
        if ($request->filled('payload')) {
            $query->where('payload', 'like', "%{$request->string('payload')}%");
            
        }

        if ($request->filled('request_response') || $request->filled('payload')) {
            $rows = $query->get();
            $items = $rows->map(fn($row) => $this->mapRow($row));

            return response()->json([
                'data' => $items,
                'meta' => [
                    'total' => $rows->count(),
                ],
            ]);
        }

        if ($request->filled('id') || $request->filled('payment_id')) {
            $row = $query->first();

            if (!$row) {
                return response()->json(['message' => 'Log record not found.'], 404);
            }

            $data = $this->mapRow($row);

            return response()->json($data);
        }

        $rows = $query->get();
        $items = $rows->map(fn($row) => $this->mapRow($row));

        return response()->json([
            'data' => $items,
            'meta' => [
                'total' => $rows->count(),
            ],
        ]);
    }
    private function mapRow(ECedulaPostingLogs $row): array
    {
        return [
            'id'                => $row->id,
            'payment_id'        => $row->payment_id,
            'request_response'  => $row->request_response,
            'payload'           => $row->payload,
            'created_at'        => optional($row->created_at)->toDateTimeString(),
            'updated_at'        => optional($row->updated_at)->toDateTimeString(),
        ];
    }
}
