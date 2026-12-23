<?php

namespace App\Jobs;

use App\Services\NotificationDispatchService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DispatchChannelNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(
        public string $channel,
        public string $recipient,
        public string $subject,
        public string $message
    ) {}

    public function handle(): void
    {
        if ($this->channel === 'email') {
            Mail::raw($this->message, function ($mail) {
                $mail->to($this->recipient)->subject($this->subject);
            });
            Log::info("[NOTIFICATION][EMAIL] To: {$this->recipient} | Subject: {$this->subject}");
            return;
        }

        $res = NotificationDispatchService::sendRaw($this->recipient, $this->message, $this->channel);
        foreach ($res as $ch => $status) {
            if (($status['status'] ?? '') === 'failed' || ($status['status'] ?? '') === 'error') {
                throw new \RuntimeException("Notification delivery failed on {$ch}");
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Notification job failed after {$this->tries} attempts [{$this->channel}] to {$this->recipient}: " . $exception->getMessage());
    }
}
