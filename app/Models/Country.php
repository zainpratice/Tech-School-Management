<?php

namespace App\Models;

use Eloquent;

class Country extends Eloquent
{
    protected $fillable = ['name', 'code'];

    public function states()
    {
        return $this->hasMany(State::class);
    }
} 