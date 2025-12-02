<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hearing extends Model
{
    //
    protected $fillable = ['case_id', 'is_next','hearing_date','notes'];
    public function case()
    {
        return $this->belongsTo(Cases::class);
    }
}
