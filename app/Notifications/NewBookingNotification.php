<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage; // Wajib import
use Illuminate\Notifications\Notification;

class NewBookingNotification extends Notification
{
    use Queueable;

    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    // Kita ingin notif masuk ke Database DAN Real-time (Broadcast)
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    // Data yang disimpan di database
    public function toArray(object $notifiable): array
    {
        $schedule = $this->booking->schedule;

        return [
            'title' => 'Pesanan Baru!',
            'message' => 'Siswa ' . $this->booking->student->name . ' memesan jadwal Anda.',
            'url' => route('tutor.schedule'),
            'schedule_title' => $schedule?->title ?? 'Sesi Bimbingan',
            'student_name' => $this->booking->student->name,
            'date' => $schedule?->date ? \Carbon\Carbon::parse($schedule->date)->format('d M Y') : '-',
            'time' => $schedule
                ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') . ' - ' . \Carbon\Carbon::parse($schedule->end_time)->format('H:i')
                : '-',
        ];
    }

    // Data yang dikirim secara live lewat Reverb
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            ...$this->toArray($notifiable),
            'count' => $notifiable->unreadNotifications()->count() + 1,
        ]);
    }
}
