<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['name', 'order'];

    public function states()
    {
        return $this->hasMany(AreaState::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
