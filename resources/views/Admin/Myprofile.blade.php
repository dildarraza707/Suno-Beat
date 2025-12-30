<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <!-- Bootstrap (optional but recommended) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #eef1f5;
            margin: 0;
            padding: 0;
           background-image: url('{{ asset('picture/photo-1470225620780-dba8ba36b745.jpg') }}');
        }

        .profile-card {
            background: #fff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
            transition: .3s;
              background: rgba(255, 255, 255, 0.1);
        }

        .profile-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
           
        }

        label {
            font-weight: 600;
            color: #fafafaff;
            margin-bottom: 6px;
            display: block;
        }

        .info-box {
          color: #fafafaff;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e1e1e1;
             background-color: rgba(255, 255, 255, 0.2);
            
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 12px;
            font-size: 15px;
            transition: .2s;
            color: #fafafaff;
             background-color: rgba(255, 255, 255, 0.2);
        }

        input[type="password"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 4px rgba(0,123,255,0.4);
            
        }

        .btn-update {
            width: 50%;
            padding: 12px;
            background: #007bff;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: .3s;
            
        }

        .btn-update:hover {
            background: #005ec2;
        }

          input::placeholder {
        color: white !important;
    }

      
    </style>
</head>

<body>
<a href="{{route('index')}}"
   style="
   position: fixed;   /* page ke top-left me fix kar dega */
   top: 10px;         /* top se distance */
   left: 10px;        /* left se distance */
   display: inline-block;
   background: rgb(252, 8, 252);
   padding: 8px 14px;
   border-radius: 6px;
   font-size: 18px;
   cursor: pointer;
   text-decoration: none;
   color:  #f0f0f0;;
   z-index: 9999;">  <!-- baki content ke upar rahe -->
   ← Back
</a>

<div class="d-flex justify-content-center mt-3">
    <div style="width: fit-content;">
        @if (session('passwordapdare'))
            <div class="alert alert-success text-center">
                {{ session('passwordapdare') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif
    </div>
</div>

<div style="max-width:750px; margin:40px auto;">

    <div class="profile-card">

       <h2 class="text-center mb-4" 
    style="color:#fff; font-size:40px; font-weight:700; font-family: 'Poppins', sans-serif;">
    My Profile
</h2>

    <div class="row g-3 mb-4">

    <div class="col-md-4">
        <label>Full Name</label>
        <p class="info-box">{{ $user->name }}</p>
    </div>

    <div class="col-md-4">
        <label>Email</label>
        <p class="info-box">{{ $user->email }}</p>
    </div>

    <div class="col-md-4">
        <label>Role</label>
        <p class="info-box">{{ $user->role ?? 'User' }}</p>
    </div>

</div>

        <hr>

        <h4 class="mb-3" style="color: #fafafaff;">Change Password</h4>

        <form action="{{route('update.password')}}" method="POST">
            @csrf

            <input type="password" name="old_password" placeholder="Old Password" >
            @error('old_password')
                <span style="color:red;">{{$message}}</span>
            @enderror

            <input type="password" name="new_password" placeholder="New Password">
             @error('new_password')
                <span style="color:red;">{{$message}}</span>
            @enderror


            <input type="password" name="confirm_password" placeholder="Confirm Password">
             @error('confirm_password')
                <span style="color:red;">{{$message}}</span>
            @enderror

           <div class="d-flex justify-content-center mt-3">
    <button class="btn-update" style="background-color: rgb(252, 8, 252);">
        Update Password
    </button>
</div>

        </form>

        <hr class="my-4">

     

    </div>

</div>

</body>
</html>
