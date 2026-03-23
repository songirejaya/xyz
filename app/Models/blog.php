<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'short_description',
        'main_image',
        'slug',
        'tag',
        'full_content',
        'gallery_images'
    ];
    protected $casts = [
    'gallery_images' => 'array',
    'tags' => 'array',
];
}