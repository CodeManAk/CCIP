<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $fillable = [
        'name',
        'type',
        'location'
    ];

    public function judges()
{
    return $this->hasMany(Judge::class, 'court_id');
}

public function cases()
{
    return $this->hasMany(Cases::class, 'court_id');
}

}
