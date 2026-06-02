<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'schedule_id',
        'student_id',
        'status',
        'meeting_link',
        'completed_at',
        'completion_reminder_sent_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'completion_reminder_sent_at' => 'datetime',
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}
