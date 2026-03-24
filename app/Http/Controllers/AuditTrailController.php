<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditTrailController extends Controller
{
    /**
     * Display a listing of the audit trails.
     */
    public function index(Request $request): Response
    {
        $query = AuditTrail::with('user')
            ->orderBy('created_at', 'desc');

        // Filter by action
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }

        // Filter by model type
        if ($request->has('model_type') && $request->model_type) {
            $query->where('model_type', $request->model_type);
        }

        // Filter by user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search in description
        if ($request->has('search') && $request->search) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $auditTrails = $query->paginate($request->per_page ?? 20)->withQueryString();

        // Get available model types for filter
        $modelTypes = AuditTrail::select('model_type')
            ->distinct()
            ->pluck('model_type')
            ->map(function ($type) {
                return [
                    'value' => $type,
                    'label' => str_replace('App\\Models\\', '', $type),
                ];
            })
            ->sortBy('label')
            ->values();

        return Inertia::render('AuditTrail/Index', [
            'auditTrails' => $auditTrails,
            'filters' => [
                'action' => $request->action,
                'model_type' => $request->model_type,
                'user_id' => $request->user_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'search' => $request->search,
            ],
            'modelTypes' => $modelTypes,
        ]);
    }

    /**
     * Display the specified audit trail.
     */
    public function show(Request $request, $id): Response
    {
        $auditTrail = AuditTrail::with('user')->findOrFail($id);

        return Inertia::render('AuditTrail/Show', [
            'auditTrail' => $auditTrail,
        ]);
    }
}
