<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('name')]
class Specialization extends Model
{
    protected $cast = [
        'name' => 'array'
    ];

    public function getNameTranslate()
    {
        $name = json_decode($this->name, true);
        $locale = app()->getLocale();
        return $name[$locale] ?? $name['en'] ?? null;
    }

    // Relationships
    public function teachers() {
        return $this->hasMany(Teacher::class);
    }
}
