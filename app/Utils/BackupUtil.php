<?php

namespace App\Utils;

use Illuminate\Support\Facades\Storage;

class BackupUtil
{
    /**
     * The disk the backups are stored on (BACKUP_DISK).
     */
    public static function disk()
    {
        return Storage::disk(config('backup.backup.destination.disks')[0]);
    }

    /**
     * Backup zip files, newest first.
     *
     * @return array of ['path' => ..., 'time' => ...]
     */
    public static function backups()
    {
        $disk = self::disk();
        $files = [];
        foreach ($disk->files(config('backup.backup.name')) as $file) {
            if (substr($file, -4) == '.zip') {
                $files[] = ['path' => $file, 'time' => $disk->lastModified($file)];
            }
        }
        usort($files, function ($a, $b) {
            return $b['time'] <=> $a['time'];
        });

        return $files;
    }

    /**
     * Delete all but the newest $keep backups (BACKUP_KEEP, default 2).
     *
     * @return array deleted file paths
     */
    public static function keepLatest($keep = null)
    {
        $keep = max(1, (int) ($keep ?? config('backup.email_backup.keep', 2)));
        $deleted = [];
        foreach (array_slice(self::backups(), $keep) as $file) {
            self::disk()->delete($file['path']);
            $deleted[] = $file['path'];
        }

        return $deleted;
    }
}
