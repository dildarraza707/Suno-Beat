
@extends('Admin.sidebar')
@section('maincontant')

    <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('deletesucc'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('deletesucc') }}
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
    All Ratings

  </h1></div>
<div class="col-md-8 mt-5">
               
</div>
</div>
 
          


            <table class="table table-bordered table-hover" 
                   style="box-shadow:0 4px 12px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden; background-color:#fff;" >
              <thead style="background-color:rgb(252, 8, 252); text-align:center; font-size:25px; font-weight:bold;">

    <tr>
        <th scope="col" style="padding:15px; color:white;">#</th>
        <th scope="col" style="padding:15px; color:white;">user</th>
        <th scope="col" style="padding:15px; color:white;">Genre</th>
      <th scope="col" style="padding:15px; color:white;">stars</th>
      <th scope="col" style="padding:15px; color:white;">comment</th>
        <th scope="col" style="padding:15px; color:white;">Action</th>
    </tr>
</thead>

                <tbody style="text-align:center;">
                   @foreach ($rating as $rating)
<tr style="transition: all 0.3s ease; cursor:pointer;">

    <td style="padding:12px;">{{ $rating->id }}</td>
    <td style="padding:12px;">{{ $rating->users->name }}</td>
    <td style="padding:12px;">{{ $rating->genre->name }}</td>
    <td style="padding:12px;">{{ $rating->stars }}</td>
    <td style="padding:12px;">{{ $rating->comment }}</td>
   

</td>
<td><a href="{{route('deleterating',$rating->id)}}" style="color:red; font-size:18px;">
           <i class="fa-solid fa-trash"></i>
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