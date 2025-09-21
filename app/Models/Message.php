<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory;

    public function chat() {
        return $this->belongsTo(Chat::class, 'chat_id');
    }

    public function author() {
        return $this->belongsTo(User::class, 'author_id');
    }
}
