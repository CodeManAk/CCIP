<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Cases;

class Judgment extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'judge_name',
        'title',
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
 // ...existing code...