<?php

namespace App\Http\Controllers;

use App\Exports\BookTemplateExport;
use App\Exports\BooksExport;
use App\Imports\BooksImport;
use App\Models\ExportLog;
use App\Models\ImportLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookImportExportController extends Controller
{
    public function downloadTemplate()
    {
        return Excel::download(new BookTemplateExport(), 'book-import-template.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv',
            'duplicates_action' => 'nullable|in:update,skip',
        ]);

        $duplicatesAction = $request->input('duplicates_action', 'skip');
        $file = $request->file('file');
        $storedFile = $file->storeAs(
            'imports',
            sprintf('book-import-%s-%s.%s', now()->format('YmdHis'), Str::random(8), $file->getClientOriginalExtension()),
            'local'
        );

        $importLog = ImportLog::create([
            'user_id' => Auth::id(),
            'type' => 'book',
            'filename' => $file->getClientOriginalName(),
            'rows_processed' => 0,
            'rows_success' => 0,
            'rows_failed' => 0,
            'duplicates_action' => $duplicatesAction,
            'status' => 'queued',
            'started_at' => now(),
            'notes' => null,
        ]);

        $import = new BooksImport(Auth::id(), $duplicatesAction === 'update', $importLog->id);
        Excel::queueImport($import, $storedFile, 'local');

        // Reload import log to get final status
        $importLog->refresh();
        
        // Build message with error details if present
        $message = 'Import processed.';
        if ($importLog->status === 'completed') {
            $message = "✓ Imported {$importLog->rows_success} books";
            if ($importLog->rows_failed > 0) {
                $message .= " ({$importLog->rows_failed} failed)";
            }
            
            // Show errors from notes
            if ($importLog->notes) {
                $errors = is_string($importLog->notes) ? json_decode($importLog->notes, true) : $importLog->notes;
                if (is_array($errors) && !empty($errors)) {
                    $firstError = is_array($errors[0]) ? $errors[0]['message'] ?? json_encode($errors[0]) : $errors[0];
                    $message .= ". Issues: " . substr($firstError, 0, 100);
                }
            }
        } elseif ($importLog->status === 'failed') {
            $message = "✗ Import failed: {$importLog->error_message}";
        }

        return redirect()->back()->with('success', $message);
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:xlsx,csv,pdf',
            'fields' => 'nullable|string',
            'category' => 'nullable|string',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'in_stock' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $filters = $request->only(['category', 'min_price', 'max_price', 'in_stock', 'start_date', 'end_date']);
        $fields = $request->has('fields') ? array_filter(array_map('trim', explode(',', $request->input('fields')))) : [];
        $format = $request->input('format', 'xlsx');
        $filename = 'books-export-'.now()->format('YmdHis').'.'.$format;
        $start = now();
        $recordCount = \App\Models\Book::query()->where(function ($query) use ($filters) {
            if (! empty($filters['category'])) {
                $query->whereHas('category', fn($q) => $q->where('name', $filters['category']));
            }

            if (! empty($filters['min_price'])) {
                $query->where('price', '>=', $filters['min_price']);
            }

            if (! empty($filters['max_price'])) {
                $query->where('price', '<=', $filters['max_price']);
            }

            if (isset($filters['in_stock'])) {
                $query->where('stock_quantity', '>', 0);
            }

            if (! empty($filters['start_date'])) {
                $query->whereDate('created_at', '>=', $filters['start_date']);
            }

            if (! empty($filters['end_date'])) {
                $query->whereDate('created_at', '<=', $filters['end_date']);
            }
        })->count();

        $exportLog = ExportLog::create([
            'user_id' => Auth::id(),
            'filename' => $filename,
            'format' => $format,
            'filters' => $filters,
            'status' => $recordCount > 10000 ? 'queued' : 'processing',
            'started_at' => $start,
        ]);

        $export = new BooksExport($filters, $fields);

        if ($format === 'pdf') {
            $books = \App\Models\Book::with('category')
                ->when(! empty($filters['category']), fn($q) => $q->whereHas('category', fn($query) => $query->where('name', $filters['category'])))
                ->when(! empty($filters['min_price']), fn($q) => $q->where('price', '>=', $filters['min_price']))
                ->when(! empty($filters['max_price']), fn($q) => $q->where('price', '<=', $filters['max_price']))
                ->when(isset($filters['in_stock']), fn($q) => $q->where('stock_quantity', '>', 0))
                ->when(! empty($filters['start_date']), fn($q) => $q->whereDate('created_at', '>=', $filters['start_date']))
                ->when(! empty($filters['end_date']), fn($q) => $q->whereDate('created_at', '<=', $filters['end_date']))
                ->orderBy('created_at', 'desc')
                ->get();

            $pdf = app('dompdf.wrapper')->loadView('exports.books-pdf', [
                'books' => $books,
                'fields' => $fields ?: ['isbn', 'title', 'author', 'price', 'stock_quantity', 'category', 'description', 'created_at'],
            ]);

            $exportLog->update(['status' => 'completed', 'completed_at' => now()]);

            return $pdf->download($filename);
        }

        if ($recordCount > 10000) {
            $storagePath = 'exports/'.$filename;
            Excel::store($export, $storagePath, 'local');

            $exportLog->update([
                'status' => 'queued',
                'file_path' => $storagePath,
                'download_link' => route('admin.books.export.download', ['filename' => $filename]),
            ]);

            return redirect()->back()->with('success', 'Export request queued. The file will be available once the queue completes.');
        }

        $response = Excel::download($export, $filename, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX);
        $exportLog->update(['status' => 'completed', 'completed_at' => now()]);

        return $response;
    }

    public function downloadQueuedExport(string $filename)
    {
        $storagePath = 'exports/'.$filename;

        if (! Storage::disk('local')->exists($storagePath)) {
            abort(404, 'Export not found.');
        }

        return Storage::disk('local')->download($storagePath);
    }
}
