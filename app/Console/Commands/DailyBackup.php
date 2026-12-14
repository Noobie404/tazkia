<?php

namespace App\Console\Commands;

use App\Mail\DatabaseBackupMail;
use App\Utils\BackupUtil;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Daily backup: one full backup (same as "Create backup" in the admin panel) that is
 * kept on the server (visible on the Backup page) and emailed to BACKUP_MAIL_TO.
 * Only the newest BACKUP_KEEP backups (default 2) are kept on the server.
 */
class DailyBackup extends Command
{
    protected $signature = 'backup:daily';

    protected $description = 'Create a full backup, keep the newest 2 and email it to BACKUP_MAIL_TO';

    public function handle()
    {
        $filename = now()->format('Y-m-d-H-i-s') . '.zip';
        $path = config('backup.backup.name') . '/' . $filename;
        $disk = BackupUtil::disk();

        $this->info('Creating backup...');
        $exit_code = Artisan::call('backup:run', [
            '--filename' => $filename,
            '--disable-notifications' => true,
        ]);

        if ($exit_code !== 0 || !$disk->exists($path)) {
            $message = 'Daily backup failed: ' . trim(Artisan::output());
            Log::error($message);
            $this->error($message);
            return 1;
        }

        $deleted = BackupUtil::keepLatest();
        if (!empty($deleted)) {
            $this->info('Removed old backups: ' . implode(', ', $deleted));
        }

        $to = array_filter(array_map('trim', explode(',', (string) config('backup.email_backup.to'))));
        if (empty($to)) {
            $this->warn('BACKUP_MAIL_TO is not set: backup saved, no email sent.');
            return 0;
        }

        $size_mb = round($disk->size($path) / 1024 / 1024, 2);
        $max_mb = (float) config('backup.email_backup.max_attachment_mb', 20);
        $attach = $size_mb <= $max_mb;

        try {
            Mail::to($to)->send(new DatabaseBackupMail($attach ? $disk->path($path) : null, $filename, $size_mb));
        } catch (\Exception $e) {
            Log::error('Daily backup email failed: ' . $e->getMessage());
            $this->error('Backup saved, but sending the email failed: ' . $e->getMessage());
            return 1;
        }

        $this->info($attach
            ? "Backup {$filename} ({$size_mb} MB) saved and emailed to " . implode(', ', $to) . '.'
            : "Backup {$filename} ({$size_mb} MB) saved; too large to attach (limit {$max_mb} MB), notice emailed.");

        return 0;
    }
}
