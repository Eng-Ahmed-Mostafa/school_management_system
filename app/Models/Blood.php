<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class Blood extends Model
{

    public function parents()
    {
        return $this->hasMany(MyParent::class, 'father_blood_type_id');
    }
}
