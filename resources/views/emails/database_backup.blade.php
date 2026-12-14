<p>Hello,</p>

@if(!empty($file_path))
<p>The daily backup of <strong>{{ config('app.name') }}</strong> is attached.</p>
@else
<p>The daily backup of <strong>{{ config('app.name') }}</strong> was created, but at {{ $size_mb }} MB it is too large to attach to an email.
Download it from the Backup page in the admin panel.</p>
@endif

<p>
    File: {{ $file_name }}<br>
    Size: {{ $size_mb }} MB<br>
    Created: {{ now()->format('d-m-Y H:i') }}<br>
    Contains: database, uploaded files and the .env settings file
</p>

<p>The same backup is available on the Backup page (the newest {{ config('backup.email_backup.keep', 2) }} backups are kept).</p>

<p>This file contains the full business database and system passwords. Keep it private and do not forward it.</p>
