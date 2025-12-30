
@extends('Admin.sidebar')
@section('maincontant')

    <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('deletemusicsucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('deletemusicsucc') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if (session('M update success'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('M success') }}
            </div>
        @endif
         @if (session('M update error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('M update error') }}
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
    All Music

  </h1></div>
<div class="col-md-8 mt-5">
               <form action="/admin/music" method="post" class="d-flex align-items-center" style="max-width: 400px;">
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
 
<table class="table table-bordered table-sm"
       style="font-size:13px; background:#fff; border-radius:8px; overflow:hidden;">

    <thead style="background-color:rgb(252, 8, 252); text-align:center; font-size:14px; color:white !important;">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Artist</th>
            <th>Album</th>
            <th>Genre</th>
            <th>Year</th>
            <th>Lang</th>
            <th>Music</th>
            <th>Img</th>
            <th>Desc</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody style="text-align:center;">
       @foreach ($music as $music)
<tr>
    <td style="padding:6px;">{{ $music->id }}</td>

    <td style="padding:6px; max-width:80px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;">
        {{ $music->title }}
    </td>

    <td>
        {{ $music->artist->name ?? 'N/A' }}
    </td>

    <td>
        {{ $music->album->name ?? 'N/A' }}
    </td>

    <td>
        {{ $music->genre->name ?? 'N/A' }}
    </td>

    <td style="padding:6px;">{{ $music->year }}</td>
    <td style="padding:6px;">{{ $music->language }}</td>

    <td style="padding:0;">
        <audio controls style="width:120px; height:25px;">
            <source src="{{ asset('storage/songs/audio/' . $music->file_path) }}">
        </audio>
    </td>

    <td style="padding:0;">
        <img src="{{ asset('storage/songs/picture/' . $music->image) }}" 
             width="45" height="45" style="object-fit:cover; border-radius:4px;">
    </td>

    <td style="padding:6px; max-width:100px; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;">
        {{ $music->description }}
    </td>

    <td style="padding:6px;">{{ $music->status }}</td>

    <td style="padding:6px; font-size:16px;">
        <a href="{{route('musicedit',$music->id)}}"><i class="fa-solid fa-pen-to-square text-primary"></i></a>
        |
        <a href="{{ route('deletemusic',$music->id) }}"><i class="fa-solid fa-trash text-danger"></i></a>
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