<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Judge extends Model
{
    protected $fillable = [
        'court_id', 'name', 'code', 'experience_years', 'designation', 'appointed_at', 'retired_at',
    ];

    public function cases()
{
    return $this->belongsToMany(Cases::class, 'case_judge', 'judge_id', 'case_id')
        ->withPivot('court_id')
        ->withTimestamps();
}

public function court()
{
    return $this->belongsTo(Court::class, 'court_id');
}

}
