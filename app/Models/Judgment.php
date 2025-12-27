<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cases as CaseModel;   // <-- IMPORTANT: import your model
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Judgment extends Model
{
    use HasFactory;
    protected $table = 'judgments';

    protected $fillable = [
        'case_id',
        'judgment_date',
        'title',
        'summary',
        'document'
    ];

    public $timestamps = true;

    /**
     * A judgment belongs to one case.
     */
    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }
}
