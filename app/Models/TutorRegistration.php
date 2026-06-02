<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class TutorRegistration extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'rejection_reason',
        'cv',
        'keahlian'
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    // Relasi balik ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
