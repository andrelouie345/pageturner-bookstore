<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Validators\Failure;

class BooksImport implements ToModel, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading, WithEvents, SkipsOnFailure, ShouldQueue
{
    use Importable, SkipsFailures, InteractsWithQueue, Queueable, SerializesModels;

    public int $userId;
    public bool $updateDuplicates;
    public ?int $importLogId;
    public int $rowsProcessed = 0;
    public array $errors = [];

    public function __construct(int $userId, bool $updateDuplicates = false, ?int $importLogId = null)
    {
        $this->userId = $userId;
        $this->updateDuplicates = $updateDuplicates;
        $this->importLogId = $importLogId;
    }

    public function model(array $row)
    {
        // Check if required fields exist
        $requiredFields = ['isbn', 'title', 'author', 'price', 'stock', 'category'];
        foreach ($requiredFields as $field) {
            if (empty($row[$field])) {
                $this->errors[] = "Missing required field: {$field}";
                return null;
            }
        }

        $categoryId = Category::where('name', trim($row['category']))->value('id');

        if (! $categoryId) {
            $this->errors[] = "Category '{$row['category']}' not found. Available categories: " . 
                              Category::pluck('name')->implode(', ');
            return null;
        }

        $this->rowsProcessed++;

        $data = [
            'category_id' => $categoryId,
            'title' => trim($row['title']),
            'author' => trim($row['author']),
            'isbn' => trim($row['isbn']),
            'price' => floatval($row['price']),
            'stock_quantity' => intval($row['stock']),
            'description' => trim($row['description'] ?? ''),
        ];

        if ($this->updateDuplicates) {
            return Book::updateOrCreate(['isbn' => $data['isbn']], $data);
        }

        if (Book::where('isbn', $data['isbn'])->exists()) {
            return null;
        }

        return new Book($data);
    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function () {
                if (! $this->importLogId) {
                    return;
                }

                $failures = $this->failures();
                $allErrors = array_merge(
                    $this->errors,
                    array_map(fn(Failure $failure) => $failure->toArray(), $failures->toArray())
                );
                
                ImportLog::where('id', $this->importLogId)->update([
                    'rows_processed' => $this->rowsProcessed,
                    'rows_success' => max(0, $this->rowsProcessed - count($failures)),
                    'rows_failed' => count($failures),
                    'status' => 'completed',
                    'completed_at' => now(),
                    'notes' => !empty($allErrors) ? json_encode($allErrors) : null,
                ]);
            },
            ImportFailed::class => function (ImportFailed $event) {
                if (! $this->importLogId) {
                    return;
                }

                ImportLog::where('id', $this->importLogId)->update([
                    'status' => 'failed',
                    'error_message' => $event->getException()->getMessage(),
                    'completed_at' => now(),
                ]);
            },
        ];
    }

    public function rules(): array
    {
        return [
            '*.isbn' => ['required', 'string', 'regex:/^(?:\d{9}[\dX]|\d{13})$/'],
            '*.title' => ['required', 'string', 'max:255'],
            '*.author' => ['required', 'string', 'max:255'],
            '*.price' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            '*.stock' => ['required', 'integer', 'min:0'],
            '*.category' => ['required', 'string', 'exists:categories,name'],
            '*.description' => ['nullable', 'string'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            '*.isbn.regex' => 'ISBN must be a valid ISBN-10 or ISBN-13.',
            '*.category.exists' => 'Category must exist in the categories table.',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function onFailure(Failure ...$failures)
    {
        // The import log is updated on ImportFailed and AfterImport events.
    }
}
