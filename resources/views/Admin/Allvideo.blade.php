
@extends('Admin.sidebar')
@section('maincontant')

    <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('deletevide'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('deletevide') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if (session('videoupdatesuccess'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('videoupdatesuccess') }}
            </div>
        @endif
         @if (session('videoupdateerror'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('videoupdateerror') }}
            </div>
        @endif

       

    </div>
</div>

   

<div class="container">
    <div class="row">
        <div class="col-md-10 ">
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
    All video

  </h1></div>
<div class="col-md-8 mt-5">
               <form action="/admin/videos" method="post" class="d-flex align-items-center" style="max-width: 400px;">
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
 
<table class="table table-bordered table-md"
       style="font-size:13px; background:#fff; border-radius:8px; overflow:hidden;">

    <thead style="background-color:rgb(252, 8, 252); text-align:center; font-size:14px; color:white !important;">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Artist</th>
        
            <th>Genre</th>
            <th>Year</th>
            <th>Lang</th>
            <th>video</th>
            <th>Img</th>
            <th>Desc</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody style="text-align:center;">
        @foreach ($video as $video)
        <tr>
            <td style="padding:6px;">{{ $video->id }}</td>
            <td style="padding:6px; max-width:80px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;">
                {{ $video->title }}
            </td>
            <td style="padding:6px;">{{ $video->artist->name }}</td>
            
            <td style="padding:6px;">{{ $video->genre->name }}</td>
            <td style="padding:6px;">{{ $video->year }}</td>
            <td style="padding:6px;">{{ $video->language }}</td>

            <td style="padding:0;">
    <video controls style="width:120px; height:70px;">
        <source src="{{ asset('storage/songs/videos/' . $video->file_path) }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</td>


            <td style="padding:0;">
                <img src="{{ asset('storage/songs/picture/' . $video->image) }}" 
                     width="45" height="45" style="object-fit:cover; border-radius:4px;">
            </td>

            <td style="padding:6px; max-width:100px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;">
                {{ $video->description }}
            </td>

            <td style="padding:6px;">{{ $video->status }}</td>

            <td style="padding:6px; font-size:16px;">
                <a href="{{route('videoedit',$video->id)}}}"><i class="fa-solid fa-pen-to-square text-primary"></i></a>
                |
                <a href="{{route('deletvideo',$video->id)}}"><i class="fa-solid fa-trash text-danger"></i></a>
            </td>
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