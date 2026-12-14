<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DatabaseBackupMail extends Mailable
{
    use Queueable, SerializesModels;

    /** Full path of the backup zip, or null when it was too large to attach. */
    public $file_path;
    public $file_name;
    public $size_mb;

    public function __construct($file_path, $file_name, $size_mb)
    {
        $this->file_path = $file_path;
        $this->file_name = $file_name;
        $this->size_mb = $size_mb;
    }

    public function build()
    {
        $mail = $this->subject(config('app.name') . ' - Database backup ' . now()->format('d-m-Y'))
            ->view('emails.database_backup');

        if (!empty($this->file_path)) {
            $mail->attach($this->file_path, [
                'as' => $this->file_name,
                'mime' => 'application/zip',
            ]);
        }

        return $mail;
    }
}
