<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'photo_video',
        'caption',
        'tagline',
        'tag_kategori',
        'likes_count',
        'repost_count',
        'tag_location',
    ];
}
