@extends('Admin.sidebar')
@section('maincontant')
 <div class="d-flex justify-content-center mt-3"> 
     <div style="width: fit-content;">
        @if (session('albumaddsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('albumaddsucc') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif

    </div>
</div> 
<div class="container " style="margin-top:70px;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">

            <form action="{{route('addalbum')}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Add Album</h2>

                <input type="text" 
                       placeholder="Name" 
                       name="name" 
                       class="form-control mb-3"
                      >
                     @error('name')
        <span style="color:red;">{{ $message }}</span>
    @enderror

                <select name="artist_id" class="form-control mb-3">
    <option disabled selected>Select Artist</option>
    @foreach($data as $artist)
        <option value="{{ $artist->id }}">{{ $artist->name}}</option>
    @endforeach
</select>

                       @error('controy')
        <span style="color:red;">{{ $message }}</span>
    @enderror
    
    <select name="year" class="form-control mb-3">
    <option selected disabled>Select Year</option>
    @for ($i = 1900; $i <= date('Y'); $i++)
        <option value="{{ $i }}">{{ $i }}</option>
    @endfor
</select>

                    <!-- Upload Image -->
                  
                        <input type="file" name="pic"    class="form-control mb-3">
                        @error('pic')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                <button type="submit" class="btn w-100 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Add
                </button>
            </form>

        </div>
    </div>
</div>
<div style="height:230%">

</div>
@endsection