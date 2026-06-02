<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;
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
