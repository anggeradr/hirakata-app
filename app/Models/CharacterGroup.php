<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CharacterGroup extends Model
{
    protected $fillable = ['type', 'group_name', 'slug', 'order'];

    public function characters()
    {
        return $this->hasMany(Character::class, 'group_id')->orderBy('order');
    }
}