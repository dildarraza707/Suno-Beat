@extends('Admin.sidebar')
@section('maincontant')
  <!-- <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('genresaddsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('genresaddsucc') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif

    </div>
</div> -->
<div class="container " style="margin-top:70px;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">

            <form action="{{route('genreupdate',$updategenredata->id)}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Update Genres</h2>

                <input type="text" 
                       placeholder="Name" 
                       name="name" 
                       class="form-control mb-3"
                       value="{{$updategenredata->name}}"
                      >
                    

                <input type="text" 
                       placeholder="Desc" 
                       name="desc" 
                       class="form-control mb-3"
                        value="{{$updategenredata->description}}"
                      >
                     
                    <!-- Upload Image -->
                  
                        
                <button type="submit" class="btn w-100 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Update
                </button>
            </form>

        </div>
    </div>
</div>
<div style="height:230%">

</div>
@endsection