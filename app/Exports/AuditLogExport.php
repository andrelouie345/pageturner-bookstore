<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithCustomChunkSize;

class AuditLogExport implements FromQuery, WithHeadings, WithMapping, ShouldQueue, WithCustomChunkSize
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query->with('user')->orderBy('created_at', 'desc');
    }

    public function map($audit): array
    {
        return [
            $audit->id,
            $audit->user?->name,
            $audit->event,
            $audit->model_type,
            $audit->model_id,
            $audit->description,
            json_encode($audit->old_values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            json_encode($audit->new_values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            json_encode($audit->metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $audit->ip_address,
            $audit->created_at?->toDateTimeString(),
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'User',
            'Event',
            'Model Type',
            'Model ID',
            'Description',
            'Old Values',
            'New Values',
            'Metadata',
            'IP Address',
            'Created At',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
