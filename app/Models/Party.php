<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $fillable = ['case_id', 'party_name', 'party_type'];

    // Relationship Fix
    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }
    public function parties()
{
    return $this->hasMany(Party::class, 'case_id');
}

}
