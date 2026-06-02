<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Services\FcmNotificationService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendClassCompletionNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** @var 'end_reminder'|'completed' */
    public string $type;

    public function __construct(
        public int $bookingId,
        string $type = 'end_reminder'
    ) {
        $this->type = $type;
    }

    public function handle(): void
    {
        $booking = Booking::with(['student', 'schedule'])->find($this->bookingId);

        if (!$booking || !$booking->student || !$booking->schedule) {
            Log::warning("FCM Job: booking {$this->bookingId} tidak ditemukan.");

            return;
        }

        if ($this->type === 'end_reminder') {
            if ($booking->status !== 'confirmed') {
                return;
            }

            if ($booking->completion_reminder_sent_at) {
                return;
            }

            $endAt = Carbon::parse($booking->schedule->date . ' ' . $booking->schedule->end_time);
            if ($endAt->isFuture()) {
                return;
            }

            $title = 'Waktunya tandai kelas selesai';
            $body = 'Sesi "' . ($booking->schedule->title ?? 'Kelas') . '" sudah berakhir. '
                . 'Buka aplikasi untuk menandai selesai dan memberi ulasan.';
            $dataType = 'class_end_reminder';
        } else {
            $title = 'Kelas ditandai selesai';
            $body = 'Sesi "' . ($booking->schedule->title ?? 'Kelas') . '" selesai. '
                . 'Berikan rating untuk tutor kamu.';
            $dataType = 'class_completed';
        }

        $sent = FcmNotificationService::send(
            $booking->student->fcm_token,
            $title,
            $body,
            [
                'type' => $dataType,
                'booking_id' => (string) $booking->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        );

        if ($sent && $this->type === 'end_reminder') {
            $booking->update(['completion_reminder_sent_at' => now()]);
        }
    }
}
