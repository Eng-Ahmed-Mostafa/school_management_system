<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['classroom_name', 'status', 'level_id', 'grade_id'])]
class Classroom extends Model
{
    public function getNameTranslate()
    {
        $classroom_name = json_decode($this->classroom_name, true);
        $locale = app()->getLocale();

        return $classroom_name[$locale] ?? $classroom_name['en'] ?? null;
    }

    public function getTranslation(string $field, string $locale)
    {
        $value = $this->$field ? json_decode($this->$field, true) : [];

        return $value[$locale] ?? null;
    }

    /**
     * Relationships
     */
    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'classroom_teacher');
    }
}
