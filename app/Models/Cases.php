<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
    protected $fillable = [
        'api_token',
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
}

