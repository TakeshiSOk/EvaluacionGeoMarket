<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class user1 extends Model
{
    public function rols()
{
    return $this->hasMany(rol::class);
}

    public function chat_support()
{
    return $this->hasMany(chat_support::class);
}


    public function comments()
{
    return $this->hasMany(Comment::class);
}

    public function sells()
{
    return $this->hasMany(sell::class);
}

    public function complains()
{
    return $this->hasMany(complaint::class);
}

    public function publication_users()
{
    return $this->hasMany(publication_user::class);
}

}
