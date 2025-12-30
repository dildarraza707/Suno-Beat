<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class music extends Model
{
    protected $table = 'musics'; // explicit table name
    public function Artist()
    {
        return $this->belongsTo(artist::class,"artist_id");
    }
    public function Album()
    {
        return $this->belongsTo(album::class,"album_id");
    }
     public function genre()
    {
        return $this->belongsTo(genre::class,"genre_id");
    }
    //
  

}

