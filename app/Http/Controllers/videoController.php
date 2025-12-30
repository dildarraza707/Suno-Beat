<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\artist;
use App\Models\album;
use App\Models\genre;
use App\Models\music;
use App\Models\video;
use Illuminate\Support\Facades\File;

class videoController extends Controller
{
    function Addvideo(){
 $artists = artist::all();     // Artist list
    $genres  = genre::all();      // Genre list
   

    return view('Admin.Addvideos', compact('artists', 'genres', ));
    }
    function Insertvideo(Request $req){
    $req->validate([
        'title'     => 'required',
        'artist'    => 'required',
        
        'genre'     => 'required',
        'year'      => 'required',
        'language'  => 'required',
       'video' => 'required|mimes:mp4,mov,avi,mkv|max:50000',
        'pic'       => 'required|image',
        'desc'      => 'required',
        'status'    => 'required',
    ]);

    // Store picture
    $picture = $req->file('pic')->store('songs/picture', 'public');
    $path = basename($picture);

    // Store music file
    $musicfile = $req->file('video')->store('songs/videos', 'public');
    $videopath = basename($musicfile);

    // Insert into database
    $videos = new video ();
    $videos->title       = $req->title;
    $videos->artist_id   = $req->artist;
   
    $videos->genre_id    = $req->genre;
    $videos->year        = $req->year;
    $videos->language    = $req->language;
    $videos->file_path   = $videopath;
    $videos->image       = $path;
    $videos->description = $req->desc;
    $videos->status      = $req->status;
    $videos->save();

    if( $videos){
        return redirect()->route('video')->with('videoaddsucc','video Add successfuly');
}
else{
    return redirect()->route('video')->with('error','video not Added');
}
}
// fatchvideo
function fatchvideo(){
     $data=video::with('Artist','genre')->get();
    return view('Admin.Allvideo',['video'=>$data]);
}
function deletevideo($id){
    $delete=video::destroy($id);
if($delete){
    return redirect()->route('fatchvideo')->with('deletevide','video delete successfully');
}
else{
    return redirect()->route('fatchvideo')->with('error','Music not deleted');
}
}
//eidetvideo
function videoedit($id){
    $videos  = video::find($id);
    $artists = artist::all();
    $genres  = genre::all();

    return view('Admin.updateVideo', compact('videos','artists','genres'));
}
function updatevideo(Request $req,$id){
    $update =video::find($id);

    $update->title = $req->title;
    $update->artist_id = $req->artist;
    $update->genre_id = $req->genre;   // assume genre column
    $update->year = $req->year;
    $update->language = $req->language;
    $update->description = $req->desc;
    $update->status = $req->status;

    // ✅ Music file update
    if($req->hasFile('video')){
        $oldPath = storage_path('app/public/songs/videos/'.$update->file_path);
        if(File::exists($oldPath)){
            File::delete($oldPath);
        }
        $filePath = $req->file('video')->store('songs/videos', 'public');
        $update->file_path = basename($filePath);
    }

    // ✅ Image update (independent)
    if($req->hasFile('pic')){
        $oldPathP = storage_path('app/public/songs/picture/'.$update->image);
        if(File::exists($oldPathP)){
            File::delete($oldPathP);
        }
        $filePathPic = $req->file('pic')->store('songs/picture', 'public');
        $update->image = basename($filePathPic);
    }

    $update->save();

 if( $update){
return redirect()->route('fatchvideo')->with('videoupdatesuccess','video update successfully');
 }
 else{
    return redirect()->route('fatchvideo')->with('videoupdateerror','video not updated');
 }
}
}


