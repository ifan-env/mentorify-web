<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookingNotification extends Notification
{
    use Queueable;

    protected $bookingData;

    // Terima data pesanan dari controller
    public function __construct($bookingData)
    {
        $this->bookingData = $bookingData;
    }

    // Beritahu Laravel untuk menyimpan notif ini ke Database
    public function via($notifiable)
    {
        return ['database'];
    }

    // Format data yang akan disimpan di tabel notifications
    public function toArray($notifiable)
    {
        return [
            'title' => 'Pesanan Kelas Baru!',
            'message' => $this->bookingData['student_name'] . ' telah memesan kelas Anda.',
            'url' => '/tutor/schedule', // Link saat notif diklik
            'icon' => 'calendar' // Bisa dipakai untuk ikon UI di Blade
        ];
    }
}
