@extends('Admin.sidebar')
@section('maincontant')
<div class="container " style="margin-top:70px;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">

            <form action="{{ route('userupdate', $udata->id) }}" method="post" class="shadow p-4 mt-5 bg-white rounded">
                @csrf

                <h2 class="text-center mb-4">Update User</h2>

                <input type="text" 
                       placeholder="Username" 
                       name="username" 
                       class="form-control mb-3"
                       value="{{ $udata->name }}">

                <input type="email" 
                       placeholder="Email" 
                       name="usermail" 
                       class="form-control mb-3"
                       value="{{ $udata->email }}">

                <input type="text" 
                       placeholder="role" 
                       name="role" 
                       class="form-control mb-3"
                       value="{{ $udata->role }}"
                       >
                        

                <button type="submit" class="btn w-100 " style="background-color:rgb(252, 8, 252);color:rgba(255, 246, 255, 1); ">
                    Update
                </button>
            </form>

        </div>
    </div>
</div>

@endsection