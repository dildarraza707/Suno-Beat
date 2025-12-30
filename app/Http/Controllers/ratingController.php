<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\artist;
use App\Models\album;
use App\Models\genre;
use App\Models\music;
use App\Models\user;
use App\Models\rating;
use Illuminate\Support\Facades\Auth;

class ratingController extends Controller
{
    function rating(){
    $data=genre::all();
return view('users.RatingandFeedback',['genredata'=>$data]);
    }
    function ratingpost(Request $request){
         $request->validate([
            'genre_id' => 'nullable|exists:genres,id',
            'stars'    => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string',
        ]);
         $rating = new rating();
    $rating->user_id  = Auth::id();
    $rating->genre_id = $request->genre_id;
    $rating->stars    = $request->stars;
    $rating->comment  = $request->comment;
    $rating->save();

   if($rating){
     return back()->with('success', 'Rating submitted successfully');
   }
   else{
    return back()->with('error', 'Rating not submitted ');
   }
    }
    function allrating(){
        $data=rating::with('users','genre')->get();
    return view('Admin.Allratings',['rating'=>$data]);
    }
    //delete
function deleterating($id){
    $data = rating::destroy($id);
    if($data){
return redirect()->route('allratingandfeedbak')->with('deletesucc','rating delete successfully');
    }
}

}
