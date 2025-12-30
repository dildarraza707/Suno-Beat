<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\artist;
use App\Models\album;
use App\Models\genre;
use App\Models\music;
use App\Models\video;
use App\Models\user;
use Illuminate\Support\Facades\DB;


class userSearchingController extends Controller
{
     function search(Request $req){
    $songs= music::where('title', 'like', "%$req->usersearch%")->get();
    $artist= artist::where('name', 'like', "%$req->usersearch%")->get();
    $album= album::where('name', 'like', "%$req->usersearch%")->get();

    
           
          return view('users.search',compact('songs','artist','album'));
     }

}


