<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseType extends Model
{
    //
    public function cases()
    {
        return $this->hasMany(Cases::class, 'case_type_id');
    }

}
