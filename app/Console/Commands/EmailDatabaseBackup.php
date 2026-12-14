<?php

namespace App\Console\Commands;

use App\Mail\DatabaseBackupMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/**
 * Creates a database-only backup, emails it as an attachment and then deletes it
 * (the full backup with uploads and .env stays on the server via backup:run).
 */
class EmailDatabaseBackup extends Command
{
    protected $signature = 'backup:email-db';

    protected $description = 'Create a database-only backup and email it to BACKUP_MAIL_TO';

    public function handle()
    {
        $to = array_filter(array_map('trim', explode(',', (string) config('backup.email_backup.to'))));
        if (empty($to)) {
            $this->error('BACKUP_MAIL_TO is not set in .env, nothing to send.');
            return 1;
        }

        $filename = 'db-email-' . now()->format('Y-m-d-H-i-s') . '.zip';
        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);
        $path = config('backup.backup.name') . '/' . $filename;

        $this->info('Creating database backup...');
        $exit_code = Artisan::call('backup:run', [
            '--only-db' => true,
            '--filename' => $filename,
            '--disable-notifications' => true,
        ]);

        if ($exit_code !== 0 || !$disk->exists($path)) {
            $message = 'Database backup for email failed: ' . trim(Artisan::output());
            Log::error($message);
            $this->error($message);
            return 1;
        }

        $size_mb = round($disk->size($path) / 1024 / 1024, 2);
        $max_mb = (float) config('backup.email_backup.max_attachment_mb', 20);

        try {
            if ($size_mb > $max_mb) {
                //Too big for most mail servers: send a notice and keep the file on the server.
                Mail::to($to)->send(new DatabaseBackupMail(null, $filename, $size_mb));
                $this->warn("Backup is {$size_mb} MB (limit {$max_mb} MB): sent a notice only, file kept at {$path}.");
                return 0;
            }

            Mail::to($to)->send(new DatabaseBackupMail($disk->path($path), $filename, $size_mb));
        } catch (\Exception $e) {
            Log::error('Database backup email failed: ' . $e->getMessage());
            $this->error('Sending the email failed: ' . $e->getMessage() . " (file kept at {$path})");
            return 1;
        }

        //Emailed successfully: remove the server copy so it is not stored twice.
        $disk->delete($path);
        $this->info("Database backup ({$size_mb} MB) emailed to " . implode(', ', $to) . '.');

        return 0;
    }
}
