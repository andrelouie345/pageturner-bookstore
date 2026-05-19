<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithCustomChunkSize;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, ShouldQueue, WithCustomChunkSize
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

    public function map($order): array
    {
        return [
            $order->id,
            $order->user?->name,
            $order->status,
            number_format($order->total_amount, 2),
            $order->shipping_address,
            $order->created_at?->toDateTimeString(),
        ];
    }

    public function headings(): array
    {
        return ['Order ID', 'Customer', 'Status', 'Total Amount', 'Shipping Address', 'Created At'];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
