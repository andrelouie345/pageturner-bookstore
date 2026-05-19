<?php

namespace App\Http\Controllers;

use App\Models\BackupMonitoring;
use App\Notifications\BackupFailedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class BackupController extends Controller
{
    public function index(): View
    {
        $backupLogs = BackupMonitoring::latest()->paginate(20);

        return view('admin.backups.index', [
            'backupLogs' => $backupLogs,
        ]);
    }

    public function run(Request $request)
    {
        $startedAt = now();

        try {
            Artisan::call('backup:run');
            $output = Artisan::output();

            BackupMonitoring::create([
                'status' => 'success',
                'storage_disk' => implode(',', config('backup.backup.destination.disks', [])),
                'backup_size' => null,
                'backup_path' => null,
                'details' => ['message' => 'Manual backup completed successfully.', 'output' => $output],
                'executed_at' => $startedAt,
            ]);

            return redirect()->back()->with('success', 'Manual backup executed successfully.');
        } catch (\Throwable $e) {
            BackupMonitoring::create([
                'status' => 'failed',
                'storage_disk' => implode(',', config('backup.backup.destination.disks', [])),
                'backup_size' => null,
                'backup_path' => null,
                'details' => ['message' => $e->getMessage()],
                'executed_at' => $startedAt,
            ]);

            collect(array_filter([config('backup.notifications.mail.to')]))
                ->each(fn ($recipient) => Notification::route('mail', $recipient)
                    ->notify(new BackupFailedNotification($e->getMessage())));

            return redirect()->back()->with('error', 'Manual backup failed: '.$e->getMessage());
        }
    }
}
