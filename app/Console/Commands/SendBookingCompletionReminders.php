<?php

namespace App\Console\Commands;

use App\Jobs\SendClassCompletionNotification;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendBookingCompletionReminders extends Command
{
    protected $signature = 'bookings:send-completion-reminders';

    protected $description = 'Kirim notifikasi ke student jika jam kelas sudah lewat tapi belum ditandai selesai';

    public function handle(): int
    {
        $now = Carbon::now();

        $bookings = Booking::with(['schedule', 'student'])
            ->where('status', 'confirmed')
            ->whereNull('completion_reminder_sent_at')
            ->whereHas('schedule', function ($q) use ($now) {
                $q->whereNotNull('end_time')
                    ->whereRaw("CONCAT(date, ' ', end_time) <= ?", [$now->format('Y-m-d H:i:s')]);
            })
            ->get();

        $sent = 0;
        $skipped = 0;
        $failed = 0;

        if (\App\Services\FcmNotificationService::resolveCredentialsPath() === null) {
            $this->error('File firebase-auth.json tidak ditemukan!');
            $this->line('Copy service account JSON ke: storage/app/firebase-auth.json');

            return self::FAILURE;
        }

        foreach ($bookings as $booking) {
            if (empty($booking->student?->fcm_token)) {
                $this->warn("Booking #{$booking->id}: student tanpa FCM token, dilewati.");
                $skipped++;

                continue;
            }

            try {
                SendClassCompletionNotification::dispatchSync($booking->id, 'end_reminder');
                $booking->refresh();
                if ($booking->completion_reminder_sent_at) {
                    $sent++;
                    $this->info("Booking #{$booking->id}: notifikasi TERKIRIM ke {$booking->student->name}");
                } else {
                    $failed++;
                    $this->error("Booking #{$booking->id}: gagal kirim (cek storage/logs/laravel.log)");
                }
            } catch (\Throwable $e) {
                $failed++;
                $this->error("Booking #{$booking->id}: {$e->getMessage()}");
            }
        }

        $this->info("Selesai. terkirim={$sent}, dilewati={$skipped}, gagal={$failed}");

        return self::SUCCESS;
    }
}
