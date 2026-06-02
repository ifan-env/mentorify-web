<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Review extends Model
{
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $fillable = ['booking_id', 'rating', 'comment'];

    protected static function booted()
    {
        // 'created' berarti otomatis jalan setelah murid klik submit review
        static::created(function ($review) {
            self::updateTutorRating($review);
        });

        // (Opsional) Jika review bisa di-edit atau dihapus, rating juga harus disesuaikan
        static::updated(function ($review) {
            self::updateTutorRating($review);
        });

        static::deleted(function ($review) {
            self::updateTutorRating($review);
        });
    }

    /**
     * Logika untuk menghitung ulang rata-rata dan update profil tutor
     */
    private static function updateTutorRating($review)
    {
        // 1. Cari tahu siapa tutor dari review ini (melalui booking & schedule)
        $booking = DB::table('bookings')
            ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
            ->where('bookings.id', $review->booking_id)
            ->select('schedules.tutor_id')
            ->first();

        if ($booking) {
            $tutorId = $booking->tutor_id;

            // 2. Hitung rata-rata rating TERBARU untuk tutor ini
            $newAverageRating = DB::table('reviews')
                ->join('bookings', 'reviews.booking_id', '=', 'bookings.id')
                ->join('schedules', 'bookings.schedule_id', '=', 'schedules.id')
                ->where('schedules.tutor_id', $tutorId)
                ->avg('reviews.rating');

            // 3. Simpan hasil perhitungan ke tabel tutor_profiles
            // Pastikan kolom 'rating' sudah ada di tabel tutor_profiles
            DB::table('tutor_profiles')
                ->where('user_id', $tutorId)
                ->update(['rating' => round($newAverageRating, 1)]);
        }
    }

    /**
     * Relasi ke model Tutor (karena kamu memanggil 'tutor' di controller)
     */
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
