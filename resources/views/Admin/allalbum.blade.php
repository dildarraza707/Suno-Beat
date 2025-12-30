
@extends('Admin.sidebar')
@section('maincontant')

    <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('deletealbumsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('deletealbumsucc') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if (session('albumupdatesucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('albumupdatesucc') }}
            </div>
        @endif
         @if (session('errorakbumupdate'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('errorakbumupdate') }}
            </div>
        @endif

       

    </div>
</div>

   

<div class="container">
    <div class="row">
        <div class="col-md-10 offset-1">
            <div class="row">
<div class="col-md-4">  <h1 
    style="
      display:inline-block;
      font-weight:800;
      color:#263238;
      margin:36px 0 28px;
      letter-spacing:-0.5px;
      line-height:1.05;
      font-size:33px;
      padding:6px 18px;
      border-radius:12px;
      background:linear-gradient(180deg, rgba(255,255,255,0.6), rgba(255,255,255,0.2));
      
    ">
    All Album

  </h1></div>
<div class="col-md-8 mt-5">
                <form action="/admin/album" method="post" class="d-flex align-items-center" style="max-width: 400px;">
    @csrf

    <input 
        type="text" 
        name="search"
        class="form-control me-2" 
        placeholder="Search artist"
    >

    <button type="submit" class="btn" style="background-color:rgb(252, 8, 252); color:white;">
        Search
    </button>
</form>
</div>
</div>
 
          


            <table class="table table-bordered table-hover" 
                   style="box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden; background-color:#fff;" >
              <thead style="background-color:rgb(252, 8, 252); text-align:center; font-size:25px; font-weight:bold;">

    <tr>
        <th scope="col" style="padding:15px; color:white;">#</th>
        <th scope="col" style="padding:15px; color:white;">Name</th>
        <th scope="col" style="padding:15px; color:white;">year</th>
        <th scope="col" style="padding:15px; color:white;">artist</th>
      <th scope="col" style="padding:15px; color:white;">Image</th>
        <th scope="col" style="padding:15px; color:white;">Action</th>
    </tr>
</thead>

                <tbody style="text-align:center;">
                   @foreach ($album as $dataalbum)
<tr style="transition: all 0.3s ease; cursor:pointer;">

    <td style="padding:12px;">{{ $dataalbum->id }}</td>
    <td style="padding:12px;">{{ $dataalbum->name }}</td>
    <td style="padding:12px;">{{ $dataalbum->year }}</td>
    <td style="padding:12px;">{{ $dataalbum->artist->name }}</td>
    <td style="padding:12px;">
   <img src="{{ asset('storage/Albums/' .  $dataalbum->image) }}" width="80px">
</td>
<td><a href="{{route('deletealbum',$dataalbum->id)}}" style="color:red; font-size:18px;">
           <i class="fa-solid fa-trash"></i>
        </a>||<a href="{{route('albumedit',$dataalbum->id)}}" style="color:#007bff; font-size:18px;">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
        </td>


    <!-- Role column with color -->
    
    

</tr>
@endforeach

                </tbody>
            </table>
        </div>
    </div>
</div>
<div style="height:230%">

</div>

@endsection