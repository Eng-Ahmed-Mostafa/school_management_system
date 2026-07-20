<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class Nationalitie extends Model
{
    public function getNameTranslate()
    {
        $name = json_decode($this->name, true);
        $locale = app()->getLocale();
        return $name[$locale] ?? $name['en'] ?? null;
    }

    public function getTranslation(string $field,string $locale)
    {
        $value = $this->$field ? json_decode($this->$field, true) : [];
        return $value[$locale] ?? null;
    }

    public function parents()
    {
        return $this->hasMany(MyParent::class, 'father_nationality_id');
    }
}
