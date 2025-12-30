<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rating extends Model
{
     public function genre()
    {
        return $this->belongsTo(genre::class,"genre_id");
    }
     public function users()
    {
        return $this->belongsTo(user::class,"user_id");
    }
}

