<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Review extends Model
{
    protected $fillable = ['booking_id', 'rating', 'comment'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    protected static function booted()
    {
        static::created(function ($review) {
            self::updateTutorRating($review);
        });

        static::updated(function ($review) {
            self::updateTutorRating($review);
        });

        static::deleted(function ($review) {
            self::updateTutorRating($review);
        });
    }

    private static function updateTutorRating($review)
    {
        $booking = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('bookings.id', $review->booking_id)
            ->select('schedules.tutor_id')
            ->first();

        if ($booking) {
            $tutorId = $booking->tutor_id;

            $newAverageRating = DB::table('reviews')
                ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
                ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
                ->where('schedules.tutor_id', $tutorId)
                ->avg('reviews.rating');

            DB::table('tutor_profiles')
                ->where('user_id', $tutorId)
                ->update(['rating' => round($newAverageRating, 1)]);
        }
    }
}
