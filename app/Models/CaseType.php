<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseType extends Model
{
    protected $fillable = ['type_name']; // <-- IMPORTANT

    public function cases()
    {
        return $this->hasMany(Cases::class, 'case_type_id');
    }
}
