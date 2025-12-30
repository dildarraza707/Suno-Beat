<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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
    min-height: 100vh; /* Screen height cover kare */
    background-image: url('picture/hero.png');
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

    <!-- Page Content -->
    <div class="section">
<nav class="navbar navbar-expand-lg" >
  <div class="container-fluid">

    <!-- Brand Logo -->
    <a class="navbar-brand fw-bold" href="#" style="color: #ff0055; font-size: 28px;">
   <img src="picture/logo-no-background 1.png" alt="Logo" style="width:80px;">

    </a>

    <!-- Toggler -->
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
      <form class="d-flex mx-auto my-3 my-lg-0"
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
        <div class="col-12 col-md-6 mb-4 mb-md-0 text-center text-md-start">
            <h1 class="fw-bold" 
                style="color:white; font-size: 65px; font-family: 'Segoe UI', Tahoma;">
                All the <span style="color: rgb(252, 8, 252);">Best Songs</span> in One Place
            </h1>

            <p style="color: white; font-size: 16px;">
                All the best songs gathered in one place — from the latest chart-toppers to 
                unforgettable classics. Discover new music, revisit favorites, and enjoy 
                nonstop streaming anytime, anywhere.
                       <div>
    <a href="{{route('index')}}" target="_blank">
        <button type="button" class="herobtn">
          join
        </button>
    </a>
</div>
            </p>
            
        </div>

        <!-- Right Empty Section (For Image or Anything Later) -->
        <div class="col-12 col-md-6 text-center">
            <!-- Yahan baad me image, animation, ya lottie file laga sakte ho -->
        </div>

    </div>
</div>

    </div>
  <!-- Weekly Top Songs -->
<div class="container-fluid" style="margin-top: 50px;">
    <h1 style="color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700;">
        Weekly Top <span style="color: rgb(252, 8, 252);">Songs</span>
    </h1>

    <div class="row g-4 mt-4 text-center">
     @foreach (array_slice($songs, 0, 6) as $s)
    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <div class="card text-center p-3" 
             style="background-color: rgb(59, 58, 58); border-radius: 10px; 
                    height: 350px; display: flex; flex-direction: column; overflow: hidden;">
            
            <!-- Image -->
            <img src="{{ asset('storage/songs/picture/' . $s->image) }}" 
                 style="height:150px; width:100%; object-fit: cover; border-radius: 8px;">
            
            <!-- Title -->
            <h5 class="mt-2" style="color: white; flex-shrink: 0;">{{ $s->title }}</h5>
            
            <!-- Description -->
            <p style="color: white; flex-grow: 1; overflow: hidden; text-overflow: ellipsis;">
                {{ $s->description ?? 'Short description here.' }}
            </p>
            
            <!-- Play Button -->
            <a href="{{ route('playmusic', $s->id) }}" class="btn btn-outline-warning mt-auto">
                Play Song
            </a>
        </div>
    </div>
@endforeach


    </div>

    <!-- View All Button -->
    <div class="text-center mt-4">
        <a href="{{ route('allweektopsong') }}" 
   style="text-decoration: none; display: inline-block; padding: 10px 22px; background-color: #ffc107; color: #000; border-radius: 6px; font-weight: 600; transition: all 0.3s ease;"
   onmouseover="this.style.backgroundColor='#ffb300';" 
   onmouseout="this.style.backgroundColor='#ffc107';">
    View All <i class="fa-solid fa-arrow-right"></i>
</a>


    </div>
</div>

<!-- new releas songs -->
 <div class="container-fluid " style="margin-top: 50px;">
       <h1 style="color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700;">New Release   <span style="color: rgb(252, 8, 252);"> Songs</span></h1>
    <div class="col-md-12 mt-4">
        <div class="row g-4">

    @foreach ($release as $s)
         <div class="col-12 col-sm-6 col-md-4 col-lg-2">
        <div class="card text-center p-3" 
             style="background-color: rgb(59, 58, 58); border-radius: 10px; 
                    height: 350px; display: flex; flex-direction: column; overflow: hidden;">
            
            <!-- Image -->
            <img src="{{ asset('storage/songs/picture/' . $s->image) }}" 
                 style="height:150px; width:100%; object-fit: cover; border-radius: 8px;">
            
            <!-- Title -->
            <h5 class="mt-2" style="color: white; flex-shrink: 0;">{{ $s->title }}</h5>
            
            <!-- Description -->
            <p style="color: white; flex-grow: 1; overflow: hidden; text-overflow: ellipsis;">
                {{ $s->description ?? 'Short description here.' }}
            </p>
            
            <!-- Play Button -->
            <a href="{{ route('playmusic', $s->id) }}" class="btn btn-outline-warning mt-auto">
                Play Song
            </a>
        </div>
    </div>
        @endforeach
        
        </div>
<div class="text-center mt-4">
   <a href="{{ route('allrelese') }}" 
   style="text-decoration: none; display: inline-block; padding: 10px 22px; background-color: #ffc107; color: #000; border-radius: 6px; font-weight: 600; transition: all 0.3s ease;"
   onmouseover="this.style.backgroundColor='#ffb300';" 
   onmouseout="this.style.backgroundColor='#ffc107';">
    View All <i class="fa-solid fa-arrow-right"></i>
</a>
  </div>
        
    </div>
    </div>

<!-- tranding songs -->
<div class="container-fluid mt-5">
    <h1 class="mb-3"
        style="color:white; font-family:'Segoe UI', Tahoma; font-weight:700;">
        Trending <span style="color: rgb(252, 8, 252);">Songs</span>
    </h1>

    <!-- Responsive Wrapper -->
    <div class="table-responsive">
        <table class="table table-dark table-striped text-center align-middle w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th class="d-none d-md-table-cell">Artist</th>
                    <th class="d-none d-lg-table-cell">Year</th>
                    <th>Audio</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($trending as $tred)
                    <tr>
                        <!-- ID -->
                        <td>{{ $tred->id }}</td>

                        <!-- Image -->
                        <td>
                            <img src="{{ $tred->image 
                                ? asset('storage/songs/picture/' . $tred->image) 
                                : asset('picture/h.png') }}"
                                 style="width:70px;height:70px;
                                        object-fit:cover;border-radius:6px;">
                        </td>

                        <!-- Title -->
                        <td class="fw-bold">{{ $tred->title }}</td>

                        <!-- Artist (hide on small) -->
                        <td class="d-none d-md-table-cell">
                            {{ $tred->name ?? 'Unknown' }}
                        </td>

                        <!-- Year (hide on md & small) -->
                        <td class="d-none d-lg-table-cell">
                            {{ $tred->year ?? 'N/A' }}
                        </td>

                        <!-- Audio -->
                        <td>
                            <audio controls style="width:160px;">
                                <source src="{{ asset('storage/songs/audio/' . $tred->file_path) }}" type="audio/mpeg">
                            </audio>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


   <div class="text-center mt-4">
   <a href="{{ route('alltranding') }}" 
   style="text-decoration: none; display: inline-block; padding: 10px 22px; background-color: #ffc107; color: #000; border-radius: 6px; font-weight: 600; transition: all 0.3s ease;"
   onmouseover="this.style.backgroundColor='#ffb300';" 
   onmouseout="this.style.backgroundColor='#ffc107';">
    View All <i class="fa-solid fa-arrow-right"></i>
</a>
  </div>
        
</div>
<!-- popular artist -->
<div class="container-fluid " style="margin-top: 80px;">
    <div class="row  g-3">
        <h1 style="color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700;"><span style="color: rgb(252, 8, 252);"> Artist</span></h1>
     @foreach ($artists as $artist )
       <div class="col-6 col-sm-4 col-md-2 text-center">
    <a href="{{route('artistsong',$artist->id)}}" style="text-decoration: none;">
       <img src="{{ asset('storage/Artists/' . $artist->image) }}" 
     alt="{{ $artist->name }}" 
     class="circle-img mb-2" 
     style="height: 200px; width: 200px;">

        <h6 class="text-white mt-2">{{ $artist->name }}</h6>
    </a>
</div>

     @endforeach
      
      <div class="col-6 col-sm-4 col-md-2">
        <div class="text-center mt-4">
   <a href="{{ route('allartist') }}" 
   style="text-decoration: none; display: inline-block; padding: 10px 22px; background-color: #ffc107; color: #000; border-radius: 6px; font-weight: 600; transition: all 0.3s ease;"
   onmouseover="this.style.backgroundColor='#ffb300';" 
   onmouseout="this.style.backgroundColor='#ffc107';">
    View All <i class="fa-solid fa-arrow-right"></i>
</a>
  </div>
      </div>
  </div>
  </div>
 <!-- Video Music Section -->
<div class="container-fluid py-4" style="margin-top: 80px;">
  <h1 style="color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700;">
    Music <span style="color: rgb(252, 8, 252);">Video</span>
  </h1>

  <<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3 mt-2">
    @foreach ($videos as $video)
    <div class="col">
        <a href="{{ route('video.show', $video->id) }}" style="text-decoration:none;">

            <div style="
                background-color: rgb(59, 58, 58);
                display: flex;
                flex-direction: column;
                height: 100%;
                transition: transform 0.3s;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 6px rgba(0,0,0,0.3);
            " class="video-card">

                <!-- Video Image -->
                <img 
                    src="{{ asset('storage/songs/picture/' . $video->image) }}" 
                    alt="{{ $video->title }}" 
                    style="
                        height:180px; 
                        width:100%; 
                        object-fit:cover; 
                        display:block;
                    "
                >

                <!-- Card Body -->
                <div style="padding:8px; display:flex; flex-direction:column; justify-content:space-between; flex-grow:1;">
                    <h6 style="color:white; font-size:14px; margin-bottom:4px; line-height:1.2;">
                        {{ $video->title }}
                    </h6>
                    <p style="color:#ccc; font-size:12px; margin-bottom:4px;">
                        <i class="bi bi-person-fill"></i> {{ $video->artist_name }}
                    </p>
                    <span style="
                        font-size:10px;
                        display:inline-block;
                        padding:2px 6px;
                        background-color:#ffc107;
                        color:black;
                        border-radius:12px;
                    ">
                        {{ $video->genre_name }}
                    </span>
                </div>

            </div>
        </a>
    </div>
    @endforeach
</div>


<!-- Optional Hover Effect -->
<style>
.card:hover {
    transform: scale(1.05);
}
</style>


   

   
    
  </div>
    <div class="text-center mt-4">
   <a href="{{ route('allmusicvideo') }}" 
   style="text-decoration: none; display: inline-block; padding: 10px 22px; background-color: #ffc107; color: #000; border-radius: 6px; font-weight: 600; transition: all 0.3s ease;"
   onmouseover="this.style.backgroundColor='#ffb300';" 
   onmouseout="this.style.backgroundColor='#ffc107';">
    View All <i class="fa-solid fa-arrow-right"></i>
</a>
  </div>
</div>
<!-- topalbum -->
    <div class="container-fluid " style="margin-top: 40px;">
       <h1 style="color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-weight: 700;">Top <span style="color: rgb(252, 8, 252);"> Albums</span></h1>
    <div class="col-md-12 mt-4">
    <div class="row g-4">

        <!-- Albums Grid -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3 mt-3">
            @foreach($albums as $album)
            <div class="col">
                <a href="{{route('albumsong',$album->id)}}" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm" style="background-color: rgb(59, 58, 58); transition: transform 0.3s;">
                        
                        {{-- Album Image --}}
                        <img 
                            src="{{ asset('storage/albums/' . $album->image) }}" 
                            class="card-img-top" 
                            alt="{{ $album->album_name }}" 
                            style="height:150px; object-fit:cover; border-top-left-radius:4px; border-top-right-radius:4px;"
                        >

                        {{-- Album Info --}}
                        <div class="card-body p-2">
                            <h6 class="card-title text-white mb-1" style="font-size:14px; line-height:1.2;">
                                {{ $album->album_name }}
                            </h6>

                            <p class="text-light mb-1" style="font-size:12px;">
                                <i class="bi bi-person-fill"></i> {{ $album->artist_name }}
                            </p>

                        </div>

                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="col-12 text-center mt-4">
            <a href="{{route('allalbum')}}" class="btn btn-dark" style="font-size:16px;">
                <i class="fa-solid fa-plus"></i> View All
            </a>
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



>



     
        
    
        
    


       
        
    





    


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
