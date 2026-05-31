<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiProvider extends Model
{
    protected $fillable = [
        'name',
        'api_url',
        'api_key',
        'model',
        'response_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'api_key'   => 'encrypted',
    ];
}
