<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign up</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      background-image: url('{{ asset('picture/photo-1470225620780-dba8ba36b745.jpg') }}'); 
            background-size: cover; 
            background-position: center;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: 0;
    }

    .maincontainer {
      position: relative;
      z-index: 1;
    }

    #signBOX {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.5);
      color: white;
      transition: 0.5s all linear;
    }

    #signBOX h1 {
      font-size: 2rem;
      margin-bottom: 20px;
      font-weight: bold;
    }

    #signBOX input, 
    #signBOX textarea {
      background-color: rgba(255, 255, 255, 0.2);
      color: white;
      border: none;
    }

    #signBOX input::placeholder,
    #signBOX textarea::placeholder {
      color: #eee;
    }

    #signBOX input:focus,
    #signBOX textarea:focus {
      background-color: rgba(255, 255, 255, 0.3);
      box-shadow: none;
      border: 1px solid #ddd;
      color: white;
    }

    #signBOX:hover {
      box-shadow: 0px 0px 30px #0d6efd;
    }
  </style>
</head>
<body>
  <div class="maincontainer container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    
    <div class="col-md-4 text-center" id="signBOX">
      <form action="{{ route('signup') }}" method="post">
    @csrf

     <img src="{{ asset('picture/logo-no-background 1.png') }}" alt=""style="width:150px;" >
    <h1 class="">Create An Account</h1>

    <input type="text" placeholder="Username" name="username" class="form-control mt-3">
    @error('username')
        <span style="color:red;">{{ $message }}</span>
    @enderror

    <input type="email" placeholder="Email" name="usermail" class="form-control mt-3">
    @error('usermail')
        <span style="color:red;">{{ $message }}</span>
    @enderror

    <input type="password" placeholder="Password" name="userpassword" class="form-control mt-3">
    @error('userpassword')
        <span style="color:red;">{{ $message }}</span>
    @enderror

    <button type="submit" class="btn btn-primary mt-4 w-100">
        SIGN UP
    </button>

    <!-- Login Link -->
    <p class="mt-3" style="color:white;">
        Already have an account? 
        <a href="{{ route('loginform') }}" class="text-decoration-none text-info">Login</a>
    </p>
</form>

    </div>
  </div>
</body>
</html>
