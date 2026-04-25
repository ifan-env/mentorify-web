<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorRegistration extends Model
{
    protected $fillable = ['user_id', 'status', 'rejection_reason'];




    // Relasi balik ke tabel User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
