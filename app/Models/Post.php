<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'slug', 'title', 'excerpt', 'body', 'image', 'category', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
