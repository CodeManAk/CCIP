<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hearing extends Model
{
    protected $fillable = ['case_id', 'is_next', 'hearing_date', 'notes'];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id', 'id');
    }

    public static function nextHearing($caseId)
    {
        return self::where('case_id', $caseId)
            ->where('is_next', true)
            ->first();
    }
}
