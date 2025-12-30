
@extends('Admin.sidebar')
@section('maincontant')

    <div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('success'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if (session('updatesuccess'))
            <div class="alert alert-success text-center" role="alert">
                {{ session('updatesuccess') }}
            </div>
        @endif
         @if (session('updaterror'))
            <div class="alert alert-danger text-center" role="alert">
                {{ session(' updaterror') }}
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
    All Users

  </h1></div>
<div class="col-md-8 mt-5">
                <form action="/admin/users" method="post" class="d-flex align-items-center" style="max-width: 400px;">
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
        <th scope="col" style="padding:15px; color:white;">Mail</th>
        <th scope="col" style="padding:15px; color:white;">Role</th>
        <th scope="col" style="padding:15px; color:white;">Action</th>
    </tr>
</thead>

                <tbody style="text-align:center;">
                   @foreach ($data as $user)
<tr style="transition: all 0.3s ease; cursor:pointer;">

    <td style="padding:12px;">{{ $user->id }}</td>
    <td style="padding:12px;">{{ $user->name }}</td>
    <td style="padding:12px;">{{ $user->email }}</td>

    <!-- Role column with color -->
    <td style="padding:12px;
           background-color: {{ strtoupper($user->role) == 'ADMIN' ? '#099429ff' : (strtoupper($user->role) == 'USER' ? '#ccbf0dff' : 'white') }};
           cursor: {{ strtoupper($user->role) == 'ADMIN' ? 'not-allowed' : 'pointer' }};
           color:blake;
           font-weight:bold; color:rgba(255, 255, 255, 1); font-size:13px;">
    {{ $user->role }}
</td>
    <td style="padding:12px;">
        <a href="{{route('deleteuser', $user->id) }}" 
   style="color:#dc3545; 
          font-size:18px; 
          margin-right:10px; 
          {{ strtoupper($user->role) == 'ADMIN' ? 'cursor:not-allowed; opacity:0.5;' : '' }}">
    <i class="fa-solid fa-trash"></i>
</a>

        <a href="{{route('useredit', $user->id) }}" style="color:#007bff; font-size:18px;">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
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