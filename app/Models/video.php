<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class video extends Model
{
     public function Artist()
    {
        return $this->belongsTo(artist::class,"artist_id");
    }
    
     public function genre()
    {
        return $this->belongsTo(genre::class,"genre_id");
    }
}
