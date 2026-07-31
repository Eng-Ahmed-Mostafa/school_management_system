<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('name', 'email', 'password', 'joining_date', 'address', 'specialization_id', 'gender_id')]
class Teacher extends Model
{
    protected $casts = [
        'name' => 'array',
        'joining_date' => 'date',
    ];

    // Relationships
    public function specialization()
    {
        return $this->belongsTo(Specialization::class);
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class);
    }

    // Accessors
    public function getNameTranslate()
    {
        $name = $this->name;
        if (! is_array($name)) {
            return $name;
        }
        $locale = app()->getLocale();

        return $name[$locale] ?? $name['en'] ?? $name['ar'] ?? null;
    }

    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_teacher');
    }
}
