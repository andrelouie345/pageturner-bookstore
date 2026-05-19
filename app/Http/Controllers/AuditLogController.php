<?php

namespace App\Http\Controllers;

use App\Exports\AuditLogExport;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->query('user_id'));
        }

        if ($request->filled('event')) {
            $query->where('event', $request->query('event'));
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', $request->query('model_type'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->query('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->query('end_date'));
        }

        $auditLogs = $query->latest()->paginate(20)->withQueryString();

        return view('admin.audit.index', [
            'auditLogs' => $auditLogs,
            'filters' => $request->only(['user_id', 'event', 'model_type', 'start_date', 'end_date']),
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv',
            'user_id' => 'nullable|integer|exists:users,id',
            'event' => 'nullable|string',
            'model_type' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $query = AuditLog::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->query('user_id'));
        }

        if ($request->filled('event')) {
            $query->where('event', $request->query('event'));
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', $request->query('model_type'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->query('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->query('end_date'));
        }

        $filename = 'audit-logs-'.now()->format('YmdHis').'.'.$request->input('format');

        return Excel::download(new AuditLogExport($query), $filename, $request->input('format') === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX);
    }
}
