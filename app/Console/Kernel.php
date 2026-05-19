<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use App\Models\BackupMonitoring;
use App\Models\ScheduledTaskLog;
use App\Notifications\BackupFailedNotification;
use App\Notifications\BackupSummaryNotification;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('backup:run')->dailyAt('02:00')->withoutOverlapping()->onSuccess(function () {
            $this->logTask('backup:run', 'success', 'Daily backup completed successfully.');
            BackupMonitoring::create([
                'status' => 'success',
                'storage_disk' => implode(',', config('backup.backup.destination.disks', [])),
                'backup_size' => null,
                'backup_path' => null,
                'details' => ['message' => 'Daily backup completed successfully.'],
                'executed_at' => now(),
            ]);
        })->onFailure(function () {
            $this->logTask('backup:run', 'failed', 'Daily backup failed.');
            BackupMonitoring::create([
                'status' => 'failed',
                'storage_disk' => implode(',', config('backup.backup.destination.disks', [])),
                'backup_size' => null,
                'backup_path' => null,
                'details' => ['message' => 'Daily backup failed.'],
                'executed_at' => now(),
            ]);
            collect(array_filter([config('backup.notifications.mail.to')]))
                ->each(fn ($recipient) => Notification::route('mail', $recipient)
                    ->notify(new BackupFailedNotification('Daily backup failed.')));
        });

        $schedule->command('backup:clean')->dailyAt('03:00')->withoutOverlapping()->onSuccess(function () {
            $this->logTask('backup:clean', 'success', 'Backup cleanup completed successfully.');
        })->onFailure(function () {
            $this->logTask('backup:clean', 'failed', 'Backup cleanup failed.');
        });

        $schedule->call(function () {
            $summary = BackupMonitoring::whereBetween('executed_at', [now()->subWeek(), now()])->get();
            $total = $summary->count();
            $success = $summary->where('status', 'success')->count();
            $failed = $summary->where('status', 'failed')->count();
            $failedDetails = $summary->where('status', 'failed')->pluck('details')->map(fn($details) => is_array($details) ? json_encode($details) : $details)->implode("\n");

            collect(array_filter([config('backup.notifications.mail.to')]))
                ->each(fn ($recipient) => Notification::route('mail', $recipient)
                    ->notify(new BackupSummaryNotification([
                        'total' => $total,
                        'success' => $success,
                        'failed' => $failed,
                        'failed_details' => $failedDetails,
                    ])));
        })->weeklyOn(0, '04:00')->withoutOverlapping();

        $schedule->call(function () {
            DB::table('orders')
                ->where('status', 'pending')
                ->where('created_at', '<', now()->subDay())
                ->update(['status' => 'cancelled']);

            $this->logTask('order:cleanup-pending', 'success', 'Pending orders older than 24 hours cancelled.');
        })->hourly()->withoutOverlapping();

        $schedule->call(function () {
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('last_activity', '<', now()->subMinutes(config('session.lifetime'))->getTimestamp())
                    ->delete();
            }

            $this->logTask('session:cleanup', 'success', 'Expired sessions cleaned up.');
        })->daily()->withoutOverlapping();

        $schedule->call(function () {
            $logPath = storage_path('logs');
            $files = glob($logPath.'/*.log');
            $archiveFolder = storage_path('logs/archive');
            if (! is_dir($archiveFolder)) {
                mkdir($archiveFolder, 0755, true);
            }

            foreach ($files as $file) {
                if (filemtime($file) < now()->subDays(7)->getTimestamp()) {
                    $archivePath = $archiveFolder.'/'.basename($file).'.'.now()->format('Ymd').'.gz';
                    $data = file_get_contents($file);
                    if ($data !== false) {
                        file_put_contents($archivePath, gzencode($data, 9));
                        file_put_contents($file, '');
                    }
                }
            }

            $this->logTask('log:rotate', 'success', 'Weekly log rotation completed.');
        })->weekly()->withoutOverlapping();

        $schedule->call(function () {
            $reportPath = storage_path('app/reports/daily');
            if (! is_dir($reportPath)) {
                mkdir($reportPath, 0755, true);
            }

            $summary = DB::table('orders')
                ->selectRaw('COUNT(*) as order_count, SUM(total_amount) as revenue')
                ->whereDate('created_at', today())
                ->first();

            $report = [
                'date' => today()->toDateString(),
                'orders' => $summary->order_count ?? 0,
                'revenue' => $summary->revenue ?? 0.0,
            ];

            file_put_contents($reportPath.'/daily-report-'.today()->format('Ymd').'.json', json_encode($report, JSON_PRETTY_PRINT));

            $this->logTask('report:generate-daily', 'success', 'Daily sales report generated.');
        })->dailyAt('06:00')->withoutOverlapping();

        $schedule->call(function () {
            if (Schema::hasTable('notifications')) {
                DB::table('notifications')
                    ->where('created_at', '<', now()->subDays(90))
                    ->delete();
            }

            $this->logTask('notification:prune', 'success', 'Old notifications pruned.');
        })->weekly()->withoutOverlapping();

        $schedule->call(function () {
            if (Schema::hasTable('audit_logs')) {
                $archiveFolder = storage_path('app/audit-archive');
                if (! is_dir($archiveFolder)) {
                    mkdir($archiveFolder, 0755, true);
                }

                $records = DB::table('audit_logs')
                    ->where('created_at', '<', now()->subYear())
                    ->get();

                if ($records->isNotEmpty()) {
                    file_put_contents($archiveFolder.'/audit-archive-'.now()->format('YmdHis').'.json', $records->toJson(JSON_PRETTY_PRINT));
                }
            }

            $this->logTask('audit:archive', 'success', 'Audit logs older than one year archived.');
        })->monthly()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        require base_path('routes/console.php');
    }

    protected function logTask(string $name, string $status, string $message): void
    {
        try {
            ScheduledTaskLog::create([
                'name' => $name,
                'status' => $status,
                'message' => $message,
                'started_at' => now(),
                'finished_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Scheduled task logging failed: '.$e->getMessage());
        }
    }
}
