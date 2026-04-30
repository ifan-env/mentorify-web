<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    public function user(): BelongsTo
    {
        // Ganti 'user_id' jika nama kolom foreign key di tabel reviews berbeda
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke model Tutor (karena kamu memanggil 'tutor' di controller)
     */
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
