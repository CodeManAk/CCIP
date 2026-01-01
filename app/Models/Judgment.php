<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cases;   // <-- IMPORTANT: import your model

class Judgment extends Model
{
    protected $table = 'judgments';

    protected $fillable = [
        'case_id',
        'judge_name',
        'judgment_date',
        'summary',
        'status',
        'file_path'
    ];

    public $timestamps = true;

    /**
     * A judgment belongs to one case.
     */
    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }
}
