<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chats extends Model
{
    protected $fillable = [
        'from_user_id',
        'message',
        'to_user_id'
    ];
}
