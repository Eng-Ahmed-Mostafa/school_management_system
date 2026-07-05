<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['level_name', 'grade_id'])]
class Level extends Model
{
    public function getNameTranslate()
    {
        $level_name = json_decode($this->level_name, true);
        $locale = app()->getLocale();
        return $level_name[$locale] ?? $level_name['en'] ?? null;
    }

    public function getTranslation(string $field,string $locale)
    {
        $value = $this->$field ? json_decode($this->$field, true) : [];
        return $value[$locale] ?? null;
    }

    /**
     * relationships
     */
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classrooms()
    {
        return $this->hasMany(Classroom::class);
    }
}
