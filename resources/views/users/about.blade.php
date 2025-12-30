<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Artist</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: rgb(22, 21, 21);
             
                  /* Hide scroll until content loads */
        }

        /* Preloader */
        .preloader {
    position: fixed;
    width: 100%;
    height: 100%;
    background:linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),  url('picture/photo-1470225620780-dba8ba36b745.jpg') no-repeat center center;
    background-size: cover;  /* Image poora cover kare screen ko */
    z-index: 9999;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    opacity: 1;
    transition: opacity 1s ease;
}


        .preloader.hide {
            opacity: 0;
            pointer-events: none;
        }

        .preloader-img img {
            width: 180px;
            margin-bottom: 20px;
        }

        .preloader-circle {
            width: 60px;
            height: 60px;
            border: 8px dotted #13d1c8;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .section {
    min-height: 50vh; /* Screen height cover kare */
    background-image: url("{{ asset('picture/hero.png') }}");
    background-size: cover;   /* Image poore section ko cover kare */
    background-position: center; /* Image center me rahe */
    background-repeat: no-repeat;
    background-attachment: fixed;

    
}
.Viewall {
    width: 120px;
    height: 40px;
    border: none;
    background: rgb(252, 8, 252);
    color: white;
    font-size: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.70s ease;
    margin-top: 40px;
}

/* Correct hover */
.Viewall:hover {
    background: transparent;
    border: 1px solid white;
    color: white;
}
.herobtn{
     width: 120px;
    height: 40px;
    border: none;
    background: rgb(252, 8, 252);
    color: white;
    font-size: 20px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.70s ease;
    
}
.herobtn:hover{
    background: transparent;
    border: 1px solid white;
    color: white;
}
.circle-img {
      width: 90%;        /* image width */
      height: 100%;       /* image height */
      border-radius: 50%;  /* makes image circular */
      object-fit: cover;   /* ensures image covers the circle */
    }
    .btnsignup{
background-color: rgb(252, 8, 252);
 color: white;
  border: none;
   transition: all 0.70s ease;
    }
    .btnsignup:hover{
      background: transparent;
    border: 1px solid white;
    
    }


      
        
       
    </style>
</head>
<body>

    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <div class="preloader-img">
            <img src="picture/logo-no-background 1.png" alt="">
        </div>
        <div class="preloader-circle"></div>
    </div>

   
    <div class="section">
<nav class="navbar navbar-expand-lg" >
  <div class="container-fluid">

 
    <a class="navbar-brand fw-bold" href="#" style="color: #ff0055; font-size: 28px;">
   <img src="picture/logo-no-background 1.png" alt="Logo" style="width:80px;">

    </a>

   
    <button class="navbar-toggler" type="button"  
        data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"
        style="border-color: white; padding: 0; background: none;">
      <span style="display: block; width: 30px; height: 3px; background-color: white; position: relative;">
        <span style="content: ''; position: absolute; width: 30px; height: 3px; background-color: white; top: -10px; left: 0;"></span>
        <span style="content: ''; position: absolute; width: 30px; height: 3px; background-color: white; top: 10px; left: 0;"></span>
      </span>
    </button>

    <!-- Items -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <!-- LINKS -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 mt-3 mt-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-white" href="{{route('index')}}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{route('alltranding')}}">Trending</a>
        </li>
               <li class="nav-item">
          <a class="nav-link text-white" href="{{route('About')}}">About</a>
        </li>
           <li class="nav-item">
          <a class="nav-link text-white" href="{{route('allartist')}}">Artist</a>
        </li>
        
         
        </li>
         <li class="nav-item">
          <a class="nav-link text-white" href="{{route('rating')}}">Rating & Feedback</a>
        </li>
      </ul>

      <!-- SEARCH BAR - RESPONSIVE -->
      <<form class="d-flex mx-auto my-3 my-lg-0"
      style="width: 100%; max-width: 400px;"
      action="{{route('search')}}"
      method="post">
      @csrf

    <input 
        class="form-control rounded-pill px-4"
        type="search"
        name="usersearch"
        
        placeholder="Search songs, artists..."
        aria-label="Search"
        style="height: 45px;">

</form>


      <!-- RIGHT BUTTONS -->
      <div class="d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
             <a href="{{route('admin/dashboard')}}" 
   class="loginbtn px-4 py-2 rounded-pill"
   style="background: transparent; color:white; border:1px solid white; text-decoration:none; display:inline-block;">
  Admin
</a>


     <li class="nav-item dropdown">
    @if(Auth::check())
        <!-- Agar user login hai -->
        <a href="#" class="nav-link" data-bs-toggle="dropdown" style="position: relative; display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border-radius: 50%; background-color: rgb(252, 8, 252); color: white; font-weight: bold; text-transform: uppercase; font-size: 20px;">
            {{ substr(Auth::user()->email, 0, 1) }}
        </a>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="{{ route('profile') }}">
                    <i class="bx bx-user me-2"></i> My Profile
                </a>
            </li>
            <li>
                <div class="dropdown-divider"></div>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('logout') }}">
                    <i class="bx bx-power-off me-2"></i> Log Out
                </a>
            </li>
        </ul>
    @else
        <!-- Agar user login nahi hai -->
        <a href="#" class="nav-link" data-bs-toggle="dropdown" style="font-size: 30px; color: #faf8f8;">
            <i class="fa-solid fa-user-plus"></i>
        </a>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="{{ route('signupform') }}">
                    <i class="bx bx-cog me-2"></i> Sign Up
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('loginform') }}">
                    <i class="bx bx-credit-card me-2"></i> Login
                </a>
            </li>
        </ul>
    @endif
</li>

    </div>
  </div>
</nav>

<div class="container " style="margin-top: 130px;">
    <div class="row align-items-center">

        <!-- Left Text Section -->
        <div class="col-12 mb-4 text-center">
    <h1 class="fw-bold"
        style="color:white; font-size: 75px; font-family: 'Segoe UI', Tahoma;">
        All<span style="color: rgb(252, 8, 252);">About</span> <br>
    </h1>
</div>


        <!-- Right Empty Section (For Image or Anything Later) -->
        <div class="col-12 col-md-6 text-center">
            <!-- Yahan baad me image, animation, ya lottie file laga sakte ho -->
        </div>

    </div>
</div>

    </div>
  <!-- Weekly Top Songs -->
<!-- About Content -->
<div class="container" style="padding:60px 20px;">
    <div class="row g-4 justify-content-center">

        <!-- Card 1 -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div style="background:#1a1a1a; border-radius:12px; padding:30px; height:100%; text-align:center; transition:0.3s;">
                <div style="font-size:40px; color:#ff0057;">🎧</div>
                <h4 style="margin-top:15px;color: rgba(252, 248, 252, 1);">Who We Are</h4>
                <p style="color:#cccccc; line-height:1.7;">
                    SunoBeat is a modern music platform where you can listen to the latest
                    and trending songs from a wide range of artists. Our platform is designed
                    to give users a smooth and enjoyable music experience.
                </p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div style="background:#1a1a1a; border-radius:12px; padding:30px; height:100%; text-align:center; transition:0.3s;">
                <div style="font-size:40px; color:#ff0057;">🔥</div>
                <h4 style="margin-top:15px; color: rgba(252, 248, 252, 1);">Our Mission</h4>

                <p style="color:#cccccc; line-height:1.7;">
                    Our mission is to connect artists and listeners on a powerful and engaging
                    platform. We aim to build a vibrant music community where creativity and
                    passion come together.
                </p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-sm-6 col-lg-4">
            <div style="background:#1a1a1a; border-radius:12px; padding:30px; height:100%; text-align:center; transition:0.3s;">
                <div style="font-size:40px; color:#ff0057;">🎤</div>
                <h4 style="margin-top:15px;color: rgba(252, 248, 252, 1);">For Artists</h4>
                <p style="color:#cccccc; line-height:1.7;">
                    New artists can upload their songs on our platform and showcase their talent
                    to a global audience. SunoBeat helps musicians grow and connect with listeners.
                </p>
            </div>
        </div>

    </div>

    <!-- Extra Section -->
    <div class="container" style="margin-top:70px;">
        <div class="row align-items-center">
            <div class="col-md-6" style="margin-top:50px;">
                <h1 style="color:white; font-size:48px;">
                    Listen to Music on
                    <span style="color:rgb(252,8,252);">SunoBeat</span>
                    Enjoy Your Life
                </h1>

                <p style="color:#cccccc; line-height:1.8;">
                    SunoBeat brings you a world of music designed to match every moment of your life.
                    From relaxing vibes to energetic beats, enjoy the soundtrack that fits your mood.
                    Discover new artists, trending tracks, and your all-time favorites in one place.
                    Whether you’re working, traveling, or chilling with friends — music is always with you.
                    Enjoy your life with SunoBeat, where every beat feels better.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="picture/pngtree-cute-little-boy-wearing-cartoon-style-headphones-and-happily-listening-to-png-image_14218444-Picsart-BackgroundRemover.png"
                     alt="Music"
                     style="max-width:100%; width:400px;">
            </div>
        </div>
    </div>
</div>

</div>



      
    </div>
  
</div>

       
    </div>

   
    <!-- footer -->
<footer class="bg-dark text-light pt-5 pb-4 mt-5" style="font-family: 'Poppins', sans-serif;">
  <div class="container">
    <div class="row gy-5 gx-4">

      <!-- Brand & Description -->
      <div class="col-12 col-sm-6 col-md-3 text-center text-md-start">
        <h2 class="fw-bold mb-2" style="color: #fc08fc;">SunoBeat</h2>
        <p style="color: #ccc;">
          Discover trending tracks, top artists, playlists, and new releases. 
          SunoBeat brings music that fits your mood — anytime, anywhere.
        </p>

        <!-- Social Media -->
        <div class="d-flex justify-content-center justify-content-md-start gap-3 mt-3">
          <a href="https://www.facebook.com/" class="text-light fs-5 hover-effect"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/" class="text-light fs-5 hover-effect"><i class="bi bi-instagram"></i></a>
          <a href="https://www.youtube.com/" class="text-light fs-5 hover-effect"><i class="bi bi-youtube"></i></a>
          <a href="https://twitter.com/" class="text-light fs-5 hover-effect"><i class="bi bi-twitter"></i></a>
          <a href="https://www.tiktok.com/" class="text-light fs-5 hover-effect"><i class="bi bi-tiktok"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-12 col-sm-6 col-md-3 text-center text-md-start">
        <h5 class="fw-bold mb-3" style="color: #fc08fc;">Explore</h5>
        <ul class="list-unstyled">
          <li><a href="{{ url('/') }}" class="text-light text-decoration-none hover-link">Home</a></li>
          <li><a href="{{route('alltranding')}}" class="text-light text-decoration-none hover-link">Trending</a></li>
          <li><a href="{{route('allartist')}}" class="text-light text-decoration-none hover-link">Artists</a></li>
          <li><a href="{{route('allalbum')}}" class="text-light text-decoration-none hover-link">Albums</a></li>
          <li><a href="{{route('allrelese')}}" class="text-light text-decoration-none hover-link">All New Releases</a></li>
        </ul>
      </div>

      <!-- Account / Support -->
      <div class="col-12 col-sm-6 col-md-3 text-center text-md-start">
        <h5 class="fw-bold mb-3" style="color: #fc08fc;">Account</h5>
        <ul class="list-unstyled">
          @guest
            <li><a href="{{ route('loginform') }}" class="text-light text-decoration-none hover-link">Login</a></li>
            <li><a href="{{ route('signupform') }}" class="text-light text-decoration-none hover-link">SignUp</a></li>
          @endguest

          @auth
            <li><a href="{{ route('profile') }}" class="text-light text-decoration-none hover-link"> My Profile</a></li>
            <li>
              <a href="{{ route('logout') }}" class="text-light text-decoration-none hover-link"
                 onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                 Logout
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </li>
          @endauth

          <li><a href="{{route('loginform')}}" class="text-light text-decoration-none hover-link">Login</a></li>
          <li><a href="{{route('logout')}}" class="text-light text-decoration-none hover-link">Logout</a></li>
          <li><a href="{{route('About')}}" class="text-light text-decoration-none hover-link">About Us</a></li>
        </ul>
      </div>

      <!-- Image / Banner -->
      <div class="col-12 col-sm-6 col-md-3 text-center text-md-start">
        <img src="{{ asset('picture/pngtree-cute-little-boy-wearing-cartoon-style-headphones-and-happily-listening-to-png-image_14218444-Picsart-BackgroundRemover.png') }}" 
             alt="Partner Banner" 
             class="img-fluid rounded mt-3 mt-md-0" 
             style="max-height: 200px;">
      </div>

    </div>

    <hr class="border-secondary my-4">

    <p class="text-center text-secondary mb-0">
      © 2025 SunoBeat — All Rights Reserved.
    </p>
  </div>

  <!-- Footer CSS -->
  <style>
    .hover-effect:hover {
      color: #fc08fc !important;
      transform: scale(1.2);
      transition: all 0.3s ease;
    }
    .hover-link:hover {
      color: #fc08fc !important;
      text-decoration: underline;
      transition: all 0.3s ease;
    }
    @media (max-width: 768px) {
      footer .col-md-3 {
        text-align: center !important;
        margin-bottom: 25px;
      }
    }
  </style>
</footer>



     
        
    
        
    


       
        
    





    


    <script>
        window.addEventListener("load", function () {
            const preloader = document.getElementById("preloader");
            const content = document.getElementById("pageContent");

            // Preloader visible for 2 seconds
            setTimeout(() => {
                preloader.classList.add("hide"); // fade-out preloader

                // After preloader fades, show content with slide
                setTimeout(() => {
                    content.classList.add("show");
                    document.body.style.overflow = "auto"; // enable scroll
                }, 500); // wait for preloader fade to finish

            }, 2000);
        });

        
    </script>

</body>
</html>
