<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['user_id', 'subject', 'message', 'is_replied', 'reply_message', 'reply_by'];

    // Message belongs to a User (Client)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}