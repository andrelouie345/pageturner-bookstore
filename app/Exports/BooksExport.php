<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomChunkSize;

class BooksExport implements FromQuery, WithHeadings, WithMapping, WithCustomChunkSize
{
    protected array $filters;
    protected array $fields;

    public function __construct(array $filters = [], array $fields = [])
    {
        $this->filters = $filters;
        $this->fields = $fields ?: ['isbn', 'title', 'author', 'price', 'stock_quantity', 'category', 'description', 'created_at'];
    }

    public function query()
    {
        $query = Book::query()->with('category');

        if (! empty($this->filters['category'])) {
            $query->whereHas('category', function ($query) {
                $query->where('name', $this->filters['category']);
            });
        }

        if (! empty($this->filters['min_price'])) {
            $query->where('price', '>=', $this->filters['min_price']);
        }

        if (! empty($this->filters['max_price'])) {
            $query->where('price', '<=', $this->filters['max_price']);
        }

        if (isset($this->filters['in_stock'])) {
            $query->where('stock_quantity', '>', 0);
        }

        if (! empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }

        if (! empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function map($book): array
    {
        $row = [];

        foreach ($this->fields as $field) {
            switch ($field) {
                case 'category':
                    $row[] = $book->category?->name;
                    break;
                case 'created_at':
                    $row[] = $book->created_at?->toDateTimeString();
                    break;
                default:
                    $row[] = $book->{$field};
                    break;
            }
        }

        return $row;
    }

    public function headings(): array
    {
        return array_map(fn($field) => str_replace('_', ' ', ucfirst($field)), $this->fields);
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
