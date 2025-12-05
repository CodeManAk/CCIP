<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseJudge extends Model
{
    protected $table = 'case_judge';

    protected $fillable = [
        'case_id',
        'court_id',
        'judge_id',
    ];
}

