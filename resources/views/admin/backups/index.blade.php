@extends('layouts.app')

@section('title', 'Backup Monitoring')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Backup Monitoring</h1>
            <p class="text-gray-600 mt-2">Review recent backup activity and trigger a manual backup.</p>
        </div>

        <div class="bg-white shadow sm:rounded-lg p-6 mb-8">
            <form method="POST" action="{{ route('admin.backups.run') }}">
                @csrf
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Run Manual Backup</button>
            </form>
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Disk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($backupLogs as $log)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->executed_at?->format('Y-m-d H:i:s') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ ucfirst($log->status) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $log->storage_disk }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ \Illuminate\Support\Str::limit(json_encode($log->details), 120) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $backupLogs->links() }}
        </div>
    </div>
</div>
@endsection
