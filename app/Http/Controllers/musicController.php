<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\artist;
use App\Models\album;
use App\Models\genre;
use App\Models\music;
use Illuminate\Support\Facades\File;

class musicController extends Controller
{
    public function Addmusic()
{
    $artists = artist::all();     // Artist list
    $genres  = genre::all();      // Genre list
    $albums  = album::all();      // Album list

    return view('Admin.Addmusic', compact('artists', 'genres', 'albums'));
}

  function InsertMusic(Request $req){
    $req->validate([
        'title'     => 'required',
        'artist'    => 'required',
        'album'     => 'required',
        'genre'     => 'required',
        'year'      => 'required',
        'language'  => 'required',
        'music'     => 'required|mimes:mp3,wav,ogg',
        'pic'       => 'required|image',
        'desc'      => 'required',
        'status'    => 'required',
    ]);

    // Store picture
    $picture = $req->file('pic')->store('songs/picture', 'public');
    $path = basename($picture);

    // Store music file
    $musicfile = $req->file('music')->store('songs/audio', 'public');
    $audiopath = basename($musicfile);

    // Insert into database
    $musics = new music();
    $musics->title       = $req->title;
    $musics->artist_id   = $req->artist;
    $musics->album_id    = $req->album;
    $musics->genre_id    = $req->genre;
    $musics->year        = $req->year;
    $musics->language    = $req->language;
    $musics->file_path   = $audiopath;
    $musics->image       = $path;
    $musics->description = $req->desc;
    $musics->status      = $req->status;
    $musics->save();

    if( $musics){
        return redirect()->route('music')->with('musicaddsucc','Music Add successfuly');
}
else{
    return redirect()->route('music')->with('error','Music not Added');
}
}
function fatchmucis(){
     $data=music::with('Artist','Album','genre')->get();
    return view('Admin.Allmusic',['music'=>$data]);
}

// deletemusic
function deletemusic($id){
$delete=music::destroy($id);
if($delete){
    return redirect()->route('fatchmusic')->with('deletemusicsucc','Music delete successfully');
}
else{
    return redirect()->route('fatchmusic')->with('error','Music not deleted');
}
}
// EditeMusic
function Editmusic($id){
$data=music::find($id);
$artist=artist::all();
$album=album::all();
$genre=genre::all();
return view('Admin.updatemusic',['musicdata'=>$data,'artist'=>$artist,'album'=>$album,'genre'=>$genre]);
}

function updatemusic(Request $req, $id){
    $update = music::find($id);

    $update->title = $req->title;
    $update->artist_id = $req->artist;
    $update->album_id = $req->album;   // assume album column
    $update->genre_id = $req->genre;   // assume genre column
    $update->year = $req->year;
    $update->language = $req->language;
    $update->description = $req->desc;
    $update->status = $req->status;

    // ✅ Music file update
    if($req->hasFile('music')){
        $oldPath = storage_path('app/public/songs/audio/'.$update->file_path);
        if(File::exists($oldPath)){
            File::delete($oldPath);
        }
        $filePath = $req->file('music')->store('songs/audio', 'public');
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
return redirect()->route('fatchmusic')->with(' M update success','Music update successfully');
 }
 else{
    return redirect()->route('fatchmusic')->with('M update error','Music not updated');
 }
}

}