<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class judge extends Model
{
    protected $fillable = ['court_id', 'name','experience_years', 'code','designation','appointed_at','retired_at'];
    public function judges()
    {
        return $this->hasMany(judge::class);
    }

    public function courts()
    {
        return $this->belongsTo(Court::class, 'court_id', 'id');
    }
}
