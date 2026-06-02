<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'status',
        'bio',
        'education',
        'experience',
        'price_per_session',
        'rating',
        'display_name',
        'title',
        'avatar',
        'cv_file',
        'languages',
        'skills',
        'certifications',
        'portfolio_links',
    ];

    protected $casts = [
        'languages'         => 'array',
        'skills'            => 'array',
        'certifications'    => 'array',
        'portfolio_links'   => 'array',
        'education'         => 'array',
        'experience'        => 'array',
        'price_per_session' => 'decimal:2',
        'rating'            => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}