<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    protected $fillable = ['type', 'group_slugs', 'total', 'correct', 'wrong'];

    protected $casts = [
        'group_slugs' => 'array',
    ];
}