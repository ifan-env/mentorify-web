<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Schedule;

class Tutor extends Model
{
    protected $fillable = [
        'name',
        'email',
        'keahlian',
        'rating'
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}