<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class news extends Model
{
    protected $table = 'news';
    protected $fillable = [
        'title',
        'category',
        'excerpt',
        'content',
        'image',
        'cover_image',
        'publish_date',
        'badge_text',
        'badge_color',
        'action_text',
        'action_url',
        'status',
        'unique_id'
    ];
}
