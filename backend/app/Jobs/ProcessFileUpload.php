<?php

namespace App\Jobs;

use App\Models\TaskAttachment;
use App\Services\FileUploadService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessFileUpload implements ShouldQueue
{
    use Queueable;

    public TaskAttachment $attachment;

    public function __construct(TaskAttachment $attachment)
    {
        $this->attachment = $attachment;
    }

    public function handle(): void
    {
        $service = new FileUploadService();

        $status = $service->simulateVirusScan($this->attachment->file_path);

        $this->attachment->update(['virus_scan_status' => $status]);

        if ($status === 'infected') {
            \Storage::disk('local')->delete($this->attachment->file_path);
            $this->attachment->delete();
        }
    }
}