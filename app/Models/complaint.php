<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class complaint extends Model
{
        public function users()
{
    return $this->hasMany(user1::class);
}

        public function publications()
{
    return $this->hasMany(publication::class);
}

}
