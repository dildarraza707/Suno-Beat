<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\CheckUser;
use App\Http\Controllers\artistController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\musicController;
use App\Http\Controllers\profileController;
use App\Http\Controllers\videoController;
use App\Http\Controllers\AdminSearchController;
use App\Http\Controllers\ratingController;
use App\Http\Controllers\userSearchingController;


Route::get('/',[AuthController::class,"index"])->name('index');
Route::fallback(function () {
    return view('users.404');
});
// signup
Route::get('/signup', function () {
    return view('Auth.signup');
})->name('signupform');
Route::post('/singup',[AuthController::class,'signup'])->name('signup');
// login
Route::get('/login/form', function () {
    return view('Auth.login');
})->name('loginform');
Route::post('/login/data',[AuthController::class,'login'])->name('logindata');
// dashboaerd
Route::get('/dashboard', function () {
    return view('Admin.Dashboard');
})->name('admin/dashboard')->Middleware(IsAdmin::class);
// logout
// logout
Route::get('logout',[AuthController::class,"logout"])->name('logout');
//  my  admin profile
Route::get('myprofilr',[profileController::class,"showdataprofile"])->name('profile');
// updatepassword
Route::post('/update-password', [profileController::class, 'updatePassword'])->name('update.password');
// alluser
Route::get('all/users',[AuthController::class,"fatchuser"])->name('alluser')->Middleware(IsAdmin::class);
// deleteuser
Route::get('/deleteuser/{id}', [AuthController::class, 'deleteuser'])->name('deleteuser');
//Editeuser
Route::get('/Edituser/{id}', [AuthController::class, 'Edituser'])->name('useredit')->Middleware(IsAdmin::class);
Route::post('/updateuser/{id}', [AuthController::class, 'Update'])->name('userupdate');
// addartist
Route::get('/Addartist', function () {
    return view('Admin.addartist');
})->name('Add/artist')->Middleware(IsAdmin::class);
Route::post('/artist/data', [artistController::class, 'addartist'])->name('uploadartist')->Middleware(IsAdmin::class);
// allartist show user page
 Route::get('/veiwall/populerartist',[artistController::class,'allartist'])->name('allartist');
//  admin allartist
 Route::get('/veiwall/allartist',[artistController::class,'allartistadmin'])->name('allartistadmin')->Middleware(IsAdmin::class);
//  deleteartist
Route::get('/deleteArtist/{id}', [artistController::class, 'deleteArtist'])->name('deleteartist');
// editArtist&update
Route::get('/EditArtist/{id}', [artistController::class, 'EditArtist'])->name('Artistedit')->Middleware(IsAdmin::class);
Route::post('/updateArtist/{id}', [artistController::class, 'UpdateArtist'])->name('Artistupdate');
// Addgenres
Route::get('/Addgenres', function () {
    return view('Admin.Addgenres');
})->name('Add/genres')->Middleware(IsAdmin::class);
Route::post('/gaenres', [GenresController::class, 'addGenres'])->name('Addgenres');
// allgenres
Route::get('all/gaenres', [GenresController::class, 'FatchGenres'])->name('fatchgenres')->Middleware(IsAdmin::class);
//delete genres
Route::get('/deletegenres/{id}', [GenresController::class, 'deleteGenres'])->name('deletegenres');
// edit genres
Route::get('/EditGenres/{id}', [GenresController::class, 'EditGenre'])->name('genreedit')->Middleware(IsAdmin::class);
Route::post('/updategenre/{id}', [GenresController::class, 'Updategenre'])->name('genreupdate');
// AddAlbums
Route::get('/album}', [AlbumController::class, 'album'])->name('album')->Middleware(IsAdmin::class);
Route::post('add/album}', [AlbumController::class, 'addalbum'])->name('addalbum');
// FATCH albums
Route::get('all/album', [AlbumController::class, 'Fatchalbum'])->name('fatchalbum')->Middleware(IsAdmin::class);
// delete albums
Route::get('/deletealbum/{id}', [AlbumController::class, 'deletealbum'])->name('deletealbum');
//edit album
Route::get('/Editalbum/{id}', [AlbumController::class, 'Editalbum'])->name('albumedit')->Middleware(IsAdmin::class);
Route::post('/updatealbum/{id}', [AlbumController::class, 'updatealbum'])->name('Albumupdate');
// Add Musics
Route::get('/Add music', [musicController::class, 'Addmusic'])->name('music')->Middleware(IsAdmin::class);
Route::post('/Add music', [musicController::class, 'InsertMusic'])->name('insertmusic');
// fatchmusic
Route::get('/All music', [musicController::class, 'fatchmucis'])->name('fatchmusic')->Middleware(IsAdmin::class);

//  deletemusic
Route::get('/deletemusic/{id}', [musicController::class, 'deletemusic'])->name('deletemusic');

// edit music
Route::get('/Editmusic/{id}', [musicController::class, 'Editmusic'])->name('musicedit')->Middleware(IsAdmin::class);
Route::post('/updatemusic/{id}', [musicController::class, 'updatemusic'])->name('musicupdate');
//Addvideo
Route::get('/Add video', [videoController::class, 'Addvideo'])->name('video')->Middleware(IsAdmin::class);
Route::post('/Add video', [videoController::class, 'Insertvideo'])->name('insertvideo');
Route::get('/All video', [videoController::class, 'fatchvideo'])->name('fatchvideo')->Middleware(IsAdmin::class);
//deletevideo
Route::get('/deletevideo/{id}', [videoController::class, 'deletevideo'])->name('deletvideo');
//editvideo
Route::get('/Editvideo/{id}', [videoController::class, 'videoedit'])->name('videoedit')->Middleware(IsAdmin::class);
Route::post('/updatevideo/{id}', [videoController::class, 'updatevideo'])->name('videoupdate');
// Adminsearchbar
Route::post('/admin/users',  [AdminSearchController::class, 'users']);
Route::post('/admin/music',  [AdminSearchController::class, 'music']);
Route::post('/admin/videos', [AdminSearchController::class, 'videos']);
Route::post('/admin/artist', [AdminSearchController::class, 'artist']);
Route::post('/admin/album', [AdminSearchController::class, 'album']);
Route::post('/admin/genres', [AdminSearchController::class, 'genres']);
//rating
Route::get('/rating', [ratingController::class, 'rating'])->name('rating')->Middleware(CheckUser::class);
Route::post('/rating/upload', [ratingController::class, 'ratingpost'])->name('ratingpost');
//fatchrating
Route::get('/allrating', [ratingController::class, 'allrating'])->name('allratingandfeedbak')->Middleware(IsAdmin::class);
//deleterating
Route::get('/deleterating/{id}', [ratingController::class, 'deleterating'])->name('deleterating');

//play music

Route::get('/playmusic/{id}', [AuthController::class, 'playmusic'])->name('playmusic')->Middleware(CheckUser::class);

//alltopweeksong

Route::get('/alltopweeksongs', [AuthController::class, 'allweektopsong'])->name('allweektopsong')->Middleware(CheckUser::class);
Route::get('/allnewreleasesong', [AuthController::class, 'allrelease'])->name('allrelese')->Middleware(CheckUser::class);
Route::get('/alltranding', [AuthController::class, 'alltranding'])->name('alltranding')->Middleware(CheckUser::class);
Route::get('/allartist', [AuthController::class, 'allartist'])->name('allartist')->Middleware(CheckUser::class);
Route::get('/aristsong/{id}', [AuthController::class, 'artistsong'])->name('artistsong')->Middleware(CheckUser::class);
//vidreshowpage
Route::get('/video/{id}', [AuthController::class, 'show'])->name('video.show')->Middleware(CheckUser::class);
Route::get('/allvideo', [AuthController::class, 'allmusicvideo'])->name('allmusicvideo')->Middleware(CheckUser::class);
Route::get('/albumsong/{id}', [AuthController::class, 'albumsong'])->name('albumsong')->Middleware(CheckUser::class);
Route::get('/allalbums', [AuthController::class, 'allalbum'])->name('allalbum')->Middleware(CheckUser::class);
Route::get('/about', function () {
    return view('users.about');
})->name('About');
//usersearching
Route::post('/search', [userSearchingController::class, 'search'])->name('search');




