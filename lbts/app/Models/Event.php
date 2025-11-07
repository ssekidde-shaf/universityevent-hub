<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'venue',
        'organizer',
        'organizer_type',
        'event_type',
        'target_audience',
        'capacity'
    ];

    // Add date casting
    protected $casts = [
        'date' => 'datetime',
    ];

    // Organizer types
    const ORGANIZER_UNIVERSITY = 'university';
    const ORGANIZER_EXTERNAL = 'external';
    const ORGANIZER_STUDENT = 'student_group';

    // Event types
    const TYPE_WORKSHOP = 'workshop';
    const TYPE_SEMINAR = 'seminar';
    const TYPE_CONFERENCE = 'conference';
    const TYPE_SOCIAL = 'social';
    const TYPE_CAREER = 'career_fair';

    public function speakers()
    {
        return $this->belongsToMany(Speaker::class, 'event_speaker')
                    ->withPivot('session_role')
                    ->withTimestamps();
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Helper methods
    public function hasAvailableCapacity()
    {
        if ($this->capacity === null) return true;
        return $this->registrations()->count() < $this->capacity;
    }

    public function getAvailableSeats()
    {
        if ($this->capacity === null) return 'Unlimited';
        return $this->capacity - $this->registrations()->count();
    }

    public function getOrganizerTypes()
    {
        return [
            self::ORGANIZER_UNIVERSITY => 'University Department',
            self::ORGANIZER_STUDENT => 'Student Organization',
            self::ORGANIZER_EXTERNAL => 'External Organization',
        ];
    }

    public function getEventTypes()
    {
        return [
            self::TYPE_WORKSHOP => 'Workshop',
            self::TYPE_SEMINAR => 'Seminar',
            self::TYPE_CONFERENCE => 'Conference',
            self::TYPE_SOCIAL => 'Social Event',
            self::TYPE_CAREER => 'Career Fair',
        ];
    }
}
