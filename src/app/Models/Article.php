<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
protected $fillable = [
    'title',
    'slug',
    'excerpt',
    'content',
    'author_name',
    'reading_time',
    'is_published',
    'published_at',
];
}
