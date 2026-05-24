<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'topic',
        'ai_provider',
        'tone',
        'content',
    ];
}
