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

class AdminSearchController extends Controller
{
    public function users(Request $request)
    {
        $search = $request->search;

    $data = user::where('name', 'like', "%$search%")->get();

    return view('Admin.alluser', compact('data'));
    }

    public function music(Request $request)
    {
        $search = $request->search;

    $music =music::where('title', 'like', "%$search%")->get();

    return view('Admin.Allmusic', compact('music'));
    }

    public function videos(Request $request)
    {
        $search = $request->search;

    $video =video::where('title', 'like', "%$search%")->get();

    return view('Admin.Allvideo', compact('video'));
    }
public function artist(Request $request)
{
    $search = $request->search;

    $artist = Artist::where('name', 'like', "%$search%")->get();

    return view('Admin.allartist', compact('artist'));
}

     public function album(Request $request)
    {
        $search = $request->search;

    $album =album::where('name', 'like', "%$search%")->get();

    return view('Admin.allalbum', compact('album'));
    }
     public function genres(Request $request)
    {
       $search = $request->search;

    $genres =genre::where('name', 'like', "%$search%")->get();

    return view('Admin.Allgenres', compact('genres'));
    }
}

