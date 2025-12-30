@extends('Admin.sidebar')
@section('maincontant')
  <!-- <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('musicaddsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('musicaddsucc') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif

    </div>
</div> -->
<div class="container " style="margin-top:20px;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-6">

            <form action="{{route('musicupdate',$musicdata->id)}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Update Music</h2>

                <div class="row">
                   <div class="col-md-6">
                     <input type="text" 
                       placeholder="Title" 
                       name="title" 
                       class="form-control mb-3"
                       value="{{$musicdata->title}}"
                      >
                    
                   </div>

                <div class="col-md-6">
                    <select name="artist" class="form-control mb-3">
                            @foreach ($artist as $art)
        <option value="{{ $art->id }}" 
            {{ $musicdata->artist_id == $art->id ? 'selected' : '' }}>
            {{ $art->name }}
        </option>
    @endforeach
    
</select>
                </div>
                </div>
      <select name="album" class="form-control mb-3">
       @foreach ($album as $album)
        <option value="{{ $album->id }}" 
            {{ $musicdata->album_id == $album->id ? 'selected' : '' }}>
            {{ $album->name }}
        </option>
    @endforeach
</select>
                      
       <!-- 2ndrow -->
        <div class="row">
           <div class="col-md-6">
                 <select name="genre" class="form-control mb-3">
    @foreach ($genre as $genre)
        <option value="{{ $genre->id }}" 
            {{ $musicdata->genre_id == $genre->id ? 'selected' : '' }}>
            {{ $genre->name }}
        </option>
    @endforeach
</select>
           </div>
      <div class="col-md-6">
         <input type="text" 
                       placeholder="Year" 
                       name="year" 
                       class="form-control mb-3"
                        value="{{$musicdata->year}}"
                      >
                       
      </div>
        </div>
       <input type="text" 
                       placeholder="Language" 
                       name="language" 
                       class="form-control mb-3"
                        value="{{$musicdata->language}}"
                      >
                      
       <!-- 3rdrow -->
        <div class="row">
            <div class="col-md-6">
               <!-- File input to upload/change music -->
                 <label for="music" class="form-label"> Music</label>
<input type="file" name="music" class="form-control mb-3">

<!-- Audio preview -->
@if(isset($musicdata->file_path))
    <audio controls style="width:100%; margin-top:10px;">
        <source src="{{ asset('storage/songs/audio/' . $musicdata->file_path) }}" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>
@endif
            </div>


                    <!-- Upload Image -->
                  
                       <div class="col-md-6">
                         <label for="pic" class="form-label"> picture</label>
                         <input type="file" name="pic"    class="form-control mb-3">
                         <img src="{{ asset('storage/songs/picture/' . $musicdata->image) }}" width="150" style="object-fit: cover;">

                       </div>
        </div>
                          <div class="row mt-2">
                            <div class="col-md-6">
                                 <input type="text" 
                       placeholder="decription" 
                       name="desc" 
                       class="form-control mb-3"
                        value="{{$musicdata->description}}"
                      >
                       
                            </div>
<div class="col-md-6">
<select name="status" class="form-control">
    <option value="normal" {{ $musicdata->status == 'normal' ? 'selected' : '' }}>Normal</option>
    <option value="trending" {{ $musicdata->status == 'trending' ? 'selected' : '' }}>Trending</option>
    <option value="new" {{ $musicdata->status == 'new' ? 'selected' : '' }}>New Release</option>
    <option value="popular" {{ $musicdata->status == 'popular' ? 'selected' : '' }}>Popular</option>
</select>

 

                          </div>

     
                <button type="submit" class="btn w-100 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Update
                </button>
            </form>

        </div>
    </div>
</div>
<div style="height:230px">

</div>
@endsection