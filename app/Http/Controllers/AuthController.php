<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\music;
use App\Models\album;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    function signup(Request $req){
    
    $data = $req->validate([
        'username'      => 'required|string|max:50',
        'usermail'      => 'required|email|unique:users,email',
        'userpassword'  => 'required|min:6',
    ]);
    $data = [
    'name'   => $req->username,
    'email'   => $req->usermail,
    'password' => bcrypt($req->userpassword),
];

$users=User::create($data);

 if($users){
    return redirect()->route('loginform')->with('usersignupsuccessfuly','successfuly signup pleas login');

 }
 else{
    return redirect()->back()->with('error', 'pleas try again');
 }
    }




function login (Request $Lrequest){
$Lrequest->validate([
'usermail'=>"required|email",
 'userpassword'=>"required|min:6",
]);
$data=[
        'email' => $Lrequest->usermail,
        'password' => $Lrequest->userpassword,
];


if (Auth::attempt($data)){
    return redirect()->route('admin/dashboard');
} else {
    return back()->with("error","user not match");
}

}
// logout
function logout(){
   Auth::logout();
   return redirect()->route('loginform');
}
// myprofile
public function profile()
{
  return view('Admin.Myprofile');
    
}
// fatchuser
function fatchuser(){
    $alluser = user::all();
    return view('Admin.alluser', ['data' =>$alluser]);


}

// deleteuser
public function deleteuser($id)
{
    $delet=User::destroy($id);
if($delet){
    return redirect()->back()->with('success', 'User deleted successfully!');
}
   else{
     return redirect()->back()->with('error', 'User not deleted ');
   }
}
// Edituser
function Edituser($id){
$data=user::find($id);
if($data){
return view('Admin.updateuser',['udata'=>$data]);
}


}
function Update(Request $request, $id){
{
       
        $request->validate([
            'username' => 'required|string|max:255',
            'usermail' => 'required|email|max:255',
            'role' => 'required|string|max:50', 
        ]);

       
        $user = User::findOrFail($id);
        $user->name = $request->input('username');
        $user->email = $request->input('usermail');
        $user->role = $request->input('role');
        $user->save();

        if( $user){
            return redirect()->route('alluser')->with('updatesuccess', 'User Updated Successfully');
        }
        else{
             return redirect()->route('alluser')->with('updaterror', 'User not Updated ');
        }
    }




}


public function index()
{
    // songs
    $songs = DB::select("
        select s.id,s.title,s.year,s.file_path,s.image,a.name,s.status
        from musics s 
        inner join artists a on s.artist_id = a.id
    ");

    $trending = [];
    $release  = [];

    foreach ($songs as $song) {
        if ($song->status == "trending" && count($trending) < 3) {
            $trending[] = $song;
        } elseif ($song->status == "new" && count($release) < 6) {
            $release[] = $song;
        }
    }

    // ✅ artists (6 only)
    $artists = DB::table('artists')
                ->select('id','name','image')
                ->limit(5)
                ->get();

                
                 // ✅ videos (6 only)
$videos = DB::table('videos')
    ->join('artists','videos.artist_id','=','artists.id')
    ->join('genres','videos.genre_id','=','genres.id')
    ->select(
        'videos.id',
        'videos.title',
        'videos.image',
        'artists.name as artist_name',
        'genres.name as genre_name'
    )
    ->orderBy('videos.id','desc')
    ->take(4 )
    ->get();
$albums = DB::table('albums')
    ->join('artists', 'albums.artist_id', '=', 'artists.id')
    ->select(
        'albums.id',
        'albums.name as album_name',
        'albums.image',
        'artists.name as artist_name'
    )
    ->orderBy('albums.id', 'desc')
    ->take(4)
    ->get();



    

    //return $song->name;
     return view('users.index', compact('songs','trending','release','artists','videos','albums'));
}

function playmusic($id){
    $songdata = Music::with(['artist', 'album', 'genre'])->find($id);
    return view('users.musicplayer',compact('songdata'));
   
}

public function show($id)
{
    $video = DB::table('videos')
        ->join('artists','videos.artist_id','=','artists.id')
        ->join('genres','videos.genre_id','=','genres.id')
        ->select(
            'videos.*',
            'artists.name as artist_name',
            'genres.name as genre_name'
        )
        ->where('videos.id', $id)
        ->first();




    if (!$video) {
        abort(404);
    }

    return view('users.videoplay', compact('video'));
}
function allweektopsong(){
    $allsong=music::all();
    return view('users.alltopweeksong',compact('allsong'));
}


public function allrelease(){
    // Fetch only songs with status = 'new'
    $allsong = music::where('status', 'new')->get();

    return view('users.allnewreleaesongs', compact('allsong'));
}

function alltranding(){
    // Fetch only songs with status = 'new'
     $allsong = music::with('Artist','Album','genre')->get();
// return $allsong->artist;
    return view('users.alltrandingsongs', compact('allsong'));
}
public function allartist()
{
    $artists = Artist::all();  
    return view('users.allartist', compact('artists'));
}
public function allalbum()
{
    $albums = album::all();  
    return view('users.allalbums', compact('albums'));
}



function artistsong($id){
    $songdata = Music::with(['artist', 'album', 'genre'])
                     ->where('artist_id', $id)
                     ->get(); // get() returns collection

    return view('users.Artistsongslist', compact('songdata'));
   
}
public function albumsong($album_id)
{
    $songdata = Music::with(['artist', 'album', 'genre'])
                     ->where('album_id', $album_id) // album id ke basis pe
                     ->get();

    //return $songdata;
     return view('users.Albumbehafmusicslist', compact('songdata'));
}


public function allmusicvideo()
{
    // Fetch all videos with artist & genre
    $videos = DB::table('videos')
        ->join('artists','videos.artist_id','=','artists.id')
        ->join('genres','videos.genre_id','=','genres.id')
        ->select(
            'videos.*',
            'artists.name as artist_name',
            'genres.name as genre_name'
        )
        ->orderBy('videos.id','desc') // latest first
        ->get(); // ya paginate(10) agar pagination chahiye

    return view('users.allmusicvideos', compact('videos'));
}


}


