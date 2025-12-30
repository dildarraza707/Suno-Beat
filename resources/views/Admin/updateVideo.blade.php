@extends('Admin.sidebar')
@section('maincontant')
  <!-- <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('videoaddsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('videoaddsucc') }}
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

            <form action="{{route('videoupdate',$videos->id)}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Update Video</h2>

                <div class="row">
                   <div class="col-md-6">
                     <input type="text" 
                       placeholder="Title" 
                       name="title" 
                       class="form-control mb-3"
                     value="{{ $videos->title }}"

                      >
                   
                   </div>

                <div class="col-md-6">
                   <select name="artist" class="form-control mb-3">
                            @foreach ($artists as $art)
        <option value="{{ $art->id }}" 
            {{ $videos->artist_id == $art->id ? 'selected' : '' }}>
            {{ $art->name }}
        </option>
    @endforeach
    
</select>

                </div>
     
       <!-- 2ndrow -->
        <div class="row">
           <div class="col-md-6">
                <select name="genre" class="form-control mb-3">
    @foreach ($genres as $genre)
        <option value="{{ $genre->id }}" 
            {{ $videos->genre_id == $genre->id ? 'selected' : '' }}>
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
                       value="{{ $videos->year}}"
                      >
                       
      </div>
        </div>
       <input type="text" 
                       placeholder="Language" 
                       name="language" 
                       class="form-control mb-3"
                       value="{{ $videos->language}}"
                      >
                     
       <!-- 3rdrow -->
        <div class="row">
            <div class="col-md-6">
              <label for="video" class="form-label">Video</label>
<input 
    type="file" 
    name="video" 
    class="form-control mb-3"
    accept="video/*"
>
@if(isset($videos->file_path))
   <video controls style="width:40%; margin-top:10px;">
    <source src="{{ asset('storage/songs/videos/' . $videos->file_path) }}" type="video/mp4" >
    Your browser does not support the video tag.
</video>

@endif
                       
            </div>


                    <!-- Upload Image -->
                  
                       <div class="col-md-6">
                          <label for="pic" class="form-label"> picture</label>
                         <input type="file" name="pic"    class="form-control mb-3">
                          <img src="{{ asset('storage/songs/picture/' . $videos->image) }}" width="150" style="object-fit: cover;">
                       
                       </div>
        </div>
                          <div class="row">
                            <div class="col-md-6">
                                 <input type="text" 
                       placeholder="decription" 
                       name="desc" 
                       class="form-control mb-3"
                       value="{{ $videos->description}}"
                      >
                       
                            </div>
<div class="col-md-6">
    <select name="status" class="form-control">
    <option value="normal" {{ $videos->status == 'normal' ? 'selected' : '' }}>Normal</option>
    <option value="trending" {{ $videos->status == 'trending' ? 'selected' : '' }}>Trending</option>
    <option value="new" {{ $videos->status == 'new' ? 'selected' : '' }}>New Release</option>
    <option value="popular" {{ $videos->status == 'popular' ? 'selected' : '' }}>Popular</option>
</select>
 

</div>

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