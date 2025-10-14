<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class publication extends Model
{
                public function sells()
{
    return $this->hasMany(sell::class);
}
        public function categories()
{
    return $this->hasMany(category::class);
}

    public function publication_users()
{
    return $this->hasMany(publication_user::class);
}

    public function complains()
{
    return $this->hasMany(complaint::class);
}

    public function comments()
{
    return $this->hasMany(Comment::class);
}
}
