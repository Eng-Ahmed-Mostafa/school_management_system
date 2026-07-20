<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MyParent extends Model
{

    protected $guarded = [];

    protected $casts = [
        'father_name' => 'array',
        'mother_name' => 'array',
    ];

    public function getFatherNameTranslate()
    {
        $father_name = $this->father_name;
        $locale = app()->getLocale();
        return $father_name[$locale] ?? $father_name['en'] ?? null;
    }

    public function getMotherNameTranslate()
    {
        $mother_name = $this->mother_name;
        $locale = app()->getLocale();
        return $mother_name[$locale] ?? $mother_name['en'] ?? null;
    }

    public function getTranslation(string $field,string $locale)
    {
        $value = $this->$field ? json_decode($this->$field, true) : [];
        return $value[$locale] ?? null;
    }

    // Relationships
    public function nationality()
    {
        return $this->belongsTo(Nationalitie::class, 'father_nationality_id');
    }

    public function bloodType()
    {
        return $this->belongsTo(Blood::class, 'father_blood_type_id');
    }

    public function religion()
    {
        return $this->belongsTo(Religion::class, 'father_religion_id');
    }
}
