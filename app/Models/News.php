<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'image', 'category', 'published_at', 'author_id', 'status',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
