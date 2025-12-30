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

            <form action="{{route('Albumupdate',$albumdata->id)}}" method="post" class="shadow p-4 mt-5 bg-white rounded" enctype="multipart/form-data">
                @csrf

                <h2 class="text-center mb-4">Update Album</h2>

               <input type="text" 
       placeholder="Name" 
       name="name" 
       class="form-control mb-3"
      value="{{$albumdata->name}}"
>
                <input type="text" 
                       placeholder="yera" 
                       name="year" 
                       class="form-control mb-3"
                            value="{{$albumdata->year}}"
                      >
                  <select name="artist" class="form-control mb-3">
    @foreach ($artist as $art)
        <option value="{{ $art->id }}" 
            {{ $albumdata->artist_id == $art->id ? 'selected' : '' }}>
            {{ $art->name }}
        </option>
    @endforeach
</select>
  <input type="file" name="pic"    class="form-control mb-3">
                         <img src="{{url('storage/Albums/'.$albumdata->image) }}" alt="Image not found" width="90" height="90" style="border-radius:8px; object-fit:cover;">
                       
                <button type="submit" class="btn w-100 mt-2 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Update
                </button>
            </form>

        </div>
    </div>
</div>

@endsection