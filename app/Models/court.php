<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class court extends Model
{
    protected $fillable = ['id','name', 'type', 'location'];
    

    public function court()
    {
        return $this->belongsTo(Court::class);
    }
    public function judges()
{
    return $this->belongsToMany(Judge::class);
}
}
