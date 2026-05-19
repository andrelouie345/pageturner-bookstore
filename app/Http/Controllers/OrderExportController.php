<?php

namespace App\Http\Controllers;

use App\Exports\OrdersExport;
use App\Models\Order;
use App\Models\ExportLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class OrderExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv,pdf',
            'status' => 'nullable|string',
            'customer_id' => 'nullable|integer|exists:users,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $query = Order::with('user')->when($request->filled('status'), fn($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('customer_id'), fn($q) => $q->where('user_id', $request->query('customer_id')))
            ->when($request->filled('start_date'), fn($q) => $q->whereDate('created_at', '>=', $request->query('start_date')))
            ->when($request->filled('end_date'), fn($q) => $q->whereDate('created_at', '<=', $request->query('end_date')));

        $filename = 'orders-export-'.now()->format('YmdHis').'.'.$request->input('format');
        $filters = $request->only(['status', 'customer_id', 'start_date', 'end_date']);
        $recordCount = $query->count();

        ExportLog::create([
            'user_id' => Auth::id(),
            'filename' => $filename,
            'format' => $request->input('format'),
            'filters' => $filters,
            'status' => $recordCount > 10000 ? 'queued' : 'processing',
            'started_at' => now(),
        ]);

        if ($request->input('format') === 'pdf') {
            $orders = $query->get();
            $pdf = app('dompdf.wrapper')->loadView('exports.orders-pdf', ['orders' => $orders]);
            return $pdf->download($filename);
        }

        $export = new OrdersExport($query);

        if ($recordCount > 10000) {
            $storagePath = 'orders-exports/'.$filename;
            Excel::store($export, $storagePath, 'local');
            return redirect()->back()->with('success', 'Large order export queued. File will be ready shortly.');
        }

        return Excel::download($export, $filename, $request->input('format') === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX);
    }

    public function invoice(Order $order)
    {
        $user = Auth::user();

        if (! $user || (! $user->isAdmin() && $order->user_id !== $user->id)) {
            abort(403);
        }

        $order->load('items.book', 'user');
        $pdf = app('dompdf.wrapper')->loadView('exports.order-invoice', ['order' => $order]);

        return $pdf->download('order-invoice-'.$order->id.'.pdf');
    }
}
