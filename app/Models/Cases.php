<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
    protected $fillable = [
        'case_number',
        'title',
        'case_type_id',
        'year',
        'filing_date',
        'status',
        'isPublic',
        'description',
    ];

    public function caseType()
    {
        return $this->belongsTo(CaseType::class, 'case_type_id');
    }

    public function hearings()
    {
        return $this->hasMany(Hearing::class, 'case_id');
    }

    public function parties()
    {
        return $this->hasMany(Party::class, 'case_id');
    }

    // Many-to-Many relationship with Judge through pivot table with court_id in pivot
    public function judges()
    {
        return $this->belongsToMany(Judge::class, 'case_judge', 'case_id', 'judge_id')
            ->withPivot('court_id')
            ->withTimestamps();
    }

    public function court()
    {
        return $this->belongsTo(Court::class, 'court_id'); // if case has one court
    }

    public function judgment()
    {
        return $this->hasOne(Judgment::class, 'case_id');
    }
}
