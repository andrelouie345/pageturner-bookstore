@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Audit Logs</h1>
            <p class="text-gray-600 mt-2">Review security and change tracking history for compliance.</p>
        </div>

        <div class="bg-white shadow sm:rounded-lg p-6 mb-8">
            <form method="GET" action="{{ route('admin.audit.logs.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input name="user_id" type="text" value="{{ $filters['user_id'] ?? '' }}" placeholder="User ID" class="border rounded px-3 py-2 w-full">
                <input name="event" type="text" value="{{ $filters['event'] ?? '' }}" placeholder="Event" class="border rounded px-3 py-2 w-full">
                <input name="model_type" type="text" value="{{ $filters['model_type'] ?? '' }}" placeholder="Model Type" class="border rounded px-3 py-2 w-full">
                <input name="start_date" type="date" value="{{ $filters['start_date'] ?? '' }}" class="border rounded px-3 py-2 w-full">
                <input name="end_date" type="date" value="{{ $filters['end_date'] ?? '' }}" class="border rounded px-3 py-2 w-full">
                <div class="flex items-end gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
                    <a href="{{ route('admin.audit.logs.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}" class="bg-gray-100 text-gray-900 px-4 py-2 rounded">Export XLSX</a>
                </div>
            </form>
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Model</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($auditLogs as $log)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->event }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->model_type }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit($log->description, 80) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $auditLogs->links() }}
        </div>
    </div>
</div>
@endsection
