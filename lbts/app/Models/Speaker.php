<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    protected $fillable = ['name', 'title', 'qualification', 'organization', 'role', 'bio'];

    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_speaker')
                    ->withPivot('session_role')
                    ->withTimestamps();
    }
}
