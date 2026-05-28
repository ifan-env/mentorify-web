<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class TutorPushNotificationService
{
    public static function notifyNewBooking(Booking $booking): bool
    {
        $booking->loadMissing(['student', 'schedule']);

        return self::sendToTutor(
            $booking,
            'Pesanan baru!',
            self::studentLine($booking) . ' memesan jadwal "' . self::scheduleTitle($booking) . '".',
            'tutor_new_booking'
        );
    }

    public static function notifyClassCompleted(Booking $booking): bool
    {
        $booking->loadMissing(['student', 'schedule']);

        return self::sendToTutor(
            $booking,
            'Kelas selesai',
            self::studentLine($booking) . ' menandai sesi "' . self::scheduleTitle($booking) . '" sebagai selesai.',
            'tutor_class_completed'
        );
    }

    public static function notifyNewReview(Booking $booking, Review $review): bool
    {
        $booking->loadMissing(['student', 'schedule']);

        $stars = (int) $review->rating;

        return self::sendToTutor(
            $booking,
            'Ulasan baru',
            self::studentLine($booking) . ' memberi rating ' . $stars . '/5 untuk "' . self::scheduleTitle($booking) . '".',
            'tutor_new_review'
        );
    }

    private static function sendToTutor(
        Booking $booking,
        string $title,
        string $body,
        string $type
    ): bool {
        $tutor = self::resolveTutor($booking);

        if (!$tutor) {
            Log::warning("Tutor FCM: tutor tidak ditemukan untuk booking #{$booking->id}");

            return false;
        }

        if (empty($tutor->fcm_token)) {
            Log::warning("Tutor FCM: tutor #{$tutor->id} belum punya fcm_token");

            return false;
        }

        return FcmNotificationService::send(
            $tutor->fcm_token,
            $title,
            $body,
            [
                'type' => $type,
                'booking_id' => (string) $booking->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ]
        );
    }

    private static function resolveTutor(Booking $booking): ?User
    {
        if ($booking->relationLoaded('schedule') && $booking->schedule?->relationLoaded('tutor')) {
            return $booking->schedule->tutor;
        }

        $booking->loadMissing('schedule.tutor');

        return $booking->schedule?->tutor;
    }

    private static function scheduleTitle(Booking $booking): string
    {
        return $booking->schedule?->title ?? 'Sesi Bimbingan';
    }

    private static function studentLine(Booking $booking): string
    {
        return $booking->student?->name ?? 'Seorang student';
    }

}
