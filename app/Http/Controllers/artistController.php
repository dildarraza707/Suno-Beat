<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\artist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class artistController extends Controller
{

public function addartist(Request $req)
{
    // Validate Inputs
    $req->validate([
        'name'     => 'required',
        'controy'  => 'required',
        'pic'  => 'required',
    ]);
    $picture=$req->file('pic')->store('Artists',"public");
$path=basename($picture);
   $artist = new artist();
$artist->name = $req->name;
$artist->country_name = $req->controy;
$artist->image=$path;
$artist->save();
if($artist){
return redirect()->route('Add/artist')->with('artistaddsucc','Artist Add successfyly');
}
else{
   return redirect()->route('Add/artist')->with('error','Artist not Add please try again..'); 
}

}
// deleteartist
function deleteArtist($id){
$delete=artist::destroy($id);
if($delete){
    return redirect()->route('allartistadmin')->with('deleteartistsucc','Artist delete successfully');
}
else{
    return redirect()->route('allartistadmin')->with('error','Artist not deleted');
}
}
// EditeArtist
function EditArtist($id){
$data=artist::find($id);
if($data){
    return view('Admin.updateArtist',['artistdata'=>$data]);
}
}
// updateartist
function UpdateArtist(Request $req,$id){
$update=artist::find($id);
    $update->name=$req['name'];
    $update->country_name=$req['controy'];
  if($req->hasfile('pic')){
    $oldpath=storage_path('app/public/Artists/'.$update->image);
    if(file::exists($oldpath)){
file::delete($oldpath);
    }
    $filePath=$req->file('pic')->store('Artists',"public");
$path=basename($filePath);
$update->image=$path;
  
}
 $update->save();
if($update){
return redirect()->route('allartistadmin')->with('artistupdatesucc','Artist Update successfuly');
}
else{
    return redirect()->route('allartistadmin')->with('updateerror','Artist not Updated ');
}
}




// userpagefuntion
function allartist(){
     $artists=artist::all();
    if($artists){
    return view('users.allartist',compact('artists'));
    }
}
function allartistadmin(){
    $data=artist::all();
    if($data){
return view('Admin.allartist',['artist'=>$data]);
    }
}





   

}

