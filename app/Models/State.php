<?php

namespace App\Models;

use Eloquent;

class State extends Eloquent
{
    protected $fillable = ['name', 'country_id'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function lgas()
    {
        return $this->hasMany(Lga::class);
    }

    public function ministry()
    {
       // return $this->hasMany(Ministry::class);
    }
}
