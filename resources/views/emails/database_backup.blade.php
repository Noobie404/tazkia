<p>Hello,</p>

@if(!empty($file_path))
<p>The daily database backup of <strong>{{ config('app.name') }}</strong> is attached.</p>
@else
<p>The daily database backup of <strong>{{ config('app.name') }}</strong> was created, but at {{ $size_mb }} MB it is too large to attach to an email.
It has been kept on the server in the backup folder. Download it from the Backup page.</p>
@endif

<p>
    File: {{ $file_name }}<br>
    Size: {{ $size_mb }} MB<br>
    Created: {{ now()->format('d-m-Y H:i') }}
</p>

<p>This file contains the full business database. Keep it private and do not forward it.</p>
