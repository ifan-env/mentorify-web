<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'slug', 'name', 'emoji', 'color_from', 'color_to', 'category',
        'intro', 'description', 'fun_facts', 'topics',
    ];

    protected $casts = [
        'fun_facts' => 'array',
        'topics'    => 'array',
    ];
}
