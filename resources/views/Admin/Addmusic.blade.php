@extends('Admin.sidebar')
@section('maincontant')
  <div class="d-flex justify-content-center mt-3">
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
</div>
<div class="container " style="margin-top:20px;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-6">

            <form action="{{route('insertmusic')}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Add Music</h2>

                <div class="row">
                   <div class="col-md-6">
                     <input type="text" 
                       placeholder="Title" 
                       name="title" 
                       class="form-control mb-3"
                      >
                     @error('title')
        <span style="color:red;">{{ $message }}</span>
    @enderror
                   </div>

                <div class="col-md-6">
                    <select name="artist" class="form-control mb-3">
    <option value="">Select Artist</option>
    @foreach($artists as $artist)
        <option value="{{ $artist->id }}">
            {{ $artist->name }}
        </option>
    @endforeach
</select>
@error('artist')
    <span style="color:red;">{{ $message }}</span>
@enderror



                </div>
                </div>
      <select name="album" class="form-control mb-3">
    <option value="">Select album</option>
    @foreach($albums as $album)
        <option value="{{ $album->id }}">
            {{ $album->name }}
        </option>
    @endforeach
</select>
                       @error('album')
        <span style="color:red;">{{ $message }}</span>
    @enderror
       <!-- 2ndrow -->
        <div class="row">
           <div class="col-md-6">
                 <select name="genre" class="form-control mb-3">
    <option value="">Select genre</option>
    @foreach($genres as $genres)
        <option value="{{ $genres->id }}">
            {{ $genres->name }}
        </option>
    @endforeach
</select>
                       @error('genre')
        <span style="color:red;">{{ $message }}</span>
    @enderror
           </div>
      <div class="col-md-6">
         <input type="text" 
                       placeholder="Year" 
                       name="year" 
                       class="form-control mb-3"
                      >
                       @error('year')
        <span style="color:red;">{{ $message }}</span>
    @enderror
      </div>
        </div>
       <input type="text" 
                       placeholder="Language" 
                       name="language" 
                       class="form-control mb-3"
                      >
                       @error('language')
        <span style="color:red;">{{ $message }}</span>
    @enderror
       <!-- 3rdrow -->
        <div class="row">
            <div class="col-md-6">
                <label for="music" class="form-label"> Music</label>
               <input type="file" 
       name="music"
      
       class="form-control mb-3">

                       @error('file')
        <span style="color:red;">{{ $message }}</span>
    @enderror
            </div>


                    <!-- Upload Image -->
                  
                       <div class="col-md-6">
                          <label for="pic" class="form-label"> picture</label>
                         <input type="file" name="pic"    class="form-control mb-3">
                        @error('pic')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                       </div>
        </div>
                          <div class="row">
                            <div class="col-md-6">
                                 <input type="text" 
                       placeholder="decription" 
                       name="desc" 
                       class="form-control mb-3"
                      >
                       @error('desc')
        <span style="color:red;">{{ $message }}</span>
    @enderror
                            </div>
<div class="col-md-6">
    <select name="status" class="form-control">
    <option value="normal">Normal</option>
    <option value="trending">Trending</option>
    <option value="new">New Release</option>
    <option value="popular">Popular</option>
</select>
 @error('status')
        <span style="color:red;">{{ $message }}</span>
    @enderror

</div>

                          </div>

     
                <button type="submit" class="btn w-100 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Add
                </button>
            </form>

        </div>
    </div>
</div>
<div style="height:230px">

</div>
@endsection