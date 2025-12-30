<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\artist;
use App\Models\album;
use Illuminate\Support\Facades\File;

class AlbumController extends Controller
{
    function album(){
        $data=artist::all();
        if($data){
return view('Admin.AddAlbums',['data'=>$data]);
        }
    }
    function addalbum(Request $req){
  // Validate Inputs
    $req->validate([
        'name'     => 'required',
        'artist_id'  => 'required',
        'year'  => 'required',
        'pic'  => 'required',
    ]);
    $picture=$req->file('pic')->store('Albums',"public");
$path=basename($picture);
   $album = new album();
$album->name = $req->name;
$album->year = $req->year;
$album->artist_id = $req->artist_id;
$album->image=$path;
$album->save();

if($album){
return redirect()->route('album')->with('albumaddsucc','Album Add successfyly');
}
else{
   return redirect()->route('album')->with('error','Album not Add please try again..'); 
}

}
function Fatchalbum(){
    $data=album::with('Artist')->get();
    return view('Admin.allalbum',['album'=>$data]);
}
function deletealbum($id){
    $data= album::destroy($id);
    if($data){
    return redirect()->route('fatchalbum')->with('deletealbumsucc','Album delete successfully');
}
else{
    return redirect()->route('fatchalbum')->with('error','Album not deleted');
}
}
// EditeAlbum
function Editalbum($id){
$data=album::find($id);
$artist = artist::all();
if($data){
    return view('Admin.updatealbum',['albumdata'=>$data,"artist"=>$artist]);
}

}



// updatealbum
public function updatealbum(Request $req, $id)
{
    $update = album::find($id);
  

    if(!$update){
        return redirect()->back()->with('error','Album not found');
    }

    // Normal updates
    $update->name = $req->name;
    $update->year = $req->year;
    $update->artist_id = $req->artist;

    // Image update agar new pic mili ho
    if($req->hasFile('pic')){
        
        // Old image delete
        $oldpath = storage_path('app/public/Albums/'.$update->image);

        if(File::exists($oldpath)){
            File::delete($oldpath);
        }

        // New image upload
        $filePath = $req->file('pic')->store('Albums','public');
        $update->image = basename($filePath);
    }

    // SAVE ALWAYS — picture ho ya na ho!
    $update->save();

    return redirect()->route('fatchalbum')
            ->with('albumupdatesucc','Album updated successfully');
}



}


