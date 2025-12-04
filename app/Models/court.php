<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class court extends Model
{
    protected $fillable = [
        'name',
        'type',
        'location'
    ];

    public function judges()
    {
        return $this->hasMany(Judge::class);
    }

}
