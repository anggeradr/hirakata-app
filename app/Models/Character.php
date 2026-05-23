<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $fillable = [
        'group_id', 'character', 'romaji',
        'example_word', 'example_romaji', 'example_meaning', 'order'
    ];

    public function group()
    {
        return $this->belongsTo(CharacterGroup::class, 'group_id');
    }
}