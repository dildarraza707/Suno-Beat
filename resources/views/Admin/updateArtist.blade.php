@extends('Admin.sidebar')
@section('maincontant')
  <!-- <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('artistaddsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('artistaddsucc') }}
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

            <form action="{{route('Artistupdate',$artistdata->id)}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Update Artist</h2>

               <input type="text" 
       placeholder="Name" 
       name="name" 
       class="form-control mb-3"
      value="{{$artistdata->name}}"
>
                <input type="text" 
                       placeholder="Country" 
                       name="controy" 
                       class="form-control mb-3"
                            value="{{$artistdata->country_name}}"
                      >
                    <!-- get Image -->
                        <input type="file" name="pic"    class="form-control mb-3">
                         <img src="{{url('storage/Artists/'.$artistdata->image) }}" alt="Image not found" width="90" height="90" style="border-radius:8px; object-fit:cover;">
                       
                <button type="submit" class="btn w-100 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Update
                </button>
            </form>

        </div>
    </div>
</div>

@endsection