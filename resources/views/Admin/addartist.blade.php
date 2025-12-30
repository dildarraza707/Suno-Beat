@extends('Admin.sidebar')
@section('maincontant')
  <div class="d-flex justify-content-center mt-3">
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
</div>
<div class="container " style="margin-top:70px;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">

            <form action="{{route('uploadartist')}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Add Artist</h2>

                <input type="text" 
                       placeholder="Name" 
                       name="name" 
                       class="form-control mb-3"
                      >
                     @error('name')
        <span style="color:red;">{{ $message }}</span>
    @enderror

                <input type="text" 
                       placeholder="Country" 
                       name="controy" 
                       class="form-control mb-3"
                      >
                       @error('controy')
        <span style="color:red;">{{ $message }}</span>
    @enderror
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