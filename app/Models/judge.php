<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Judge extends Model
{
    protected $fillable = [
        'court_id','name','code','experience_years','designation','appointed_at','retired_at'
    ];

    public function court()
{
    return $this->belongsTo(Court::class, 'court_id');
}

}

