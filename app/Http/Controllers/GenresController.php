<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\genre;

class GenresController extends Controller
{
    function addGenres(Request $req){
 // Validate Inputs
    $req->validate([
        'name'     => 'required',
        'desc'  => 'required',
        
    ]);
  
   $genre = new genre();
 $genre->name = $req->name;
 $genre->description = $req->desc;
 $genre->save();
if( $genre){
return redirect()->route('Add/genres')->with('genresaddsucc','genre Add successfyly');
}
else{
   return redirect()->route('Add/genres')->with('error','genre  not Add please try again..'); 
}
    }
    // fatchgeres
    function FatchGenres(){
        $data=genre::all();
        if($data){
return view('Admin.Allgenres',['genres'=>$data]);
        }
    }
    // deletegenres
function deleteGenres($id){
$delete=genre::destroy($id);
if($delete){
    return redirect()->route('fatchgenres')->with('deletegenresucc','genre delete successfully');
}
else{
    return redirect()->route('fatchgenres')->with('error','Genre not deleted');
}
}
// EditeGenre
function EditGenre($id){
$data=Genre::find($id);
if($data){
    return view('Admin.updategenre',['updategenredata'=>$data]);
}
}
// update
function Updategenre(Request $req,$id){
    
$update=genre::find($id);
    $update->name=$req['name'];
    $update->description=$req['desc'];
   $update->save();
   if($update){
return redirect()->route('fatchgenres')->with('genreupdatesucc','genre update successfily');
   }
   else{
    return redirect()->route('fatchgenres')->with('genreupdateerror','genre not updated');
   }
}

}

