<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Chat extends Model
{
    /** @use HasFactory<\Database\Factories\ChatFactory> */
    use HasFactory;

    public function users() {
        return $this->belongsToMany(User::class, 'chat_user', 'chat_id','user_id');
    }   

    public function messages() {
        return $this->hasMany(Message::class,'chat_id');
    }

    public function owner() {
        return $this->belongsTo(User::class, 'owner_id');
    }

}
