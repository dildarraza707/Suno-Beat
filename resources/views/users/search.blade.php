<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Music Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: black;
        color: white;
        padding-top: 80px; /* Navbar spacing */
    }

    .card {
        background-color: #3b3a3a;
        border-radius: 10px;
        transition: transform 0.3s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    
    
</style>
</head>
<body>

<!-- Back to Top Button -->
<a href="{{route('index')}}" 
   class="btn btn-warning" 
   style="text-decoration: none; 
          font-size: 18px; 
          padding: 12px 25px; 
          border-radius: 8px;">
    ← Back
</a>




<div class="container">
    <div class="row g-3">
        @php
            $results = collect([]);
            if(!empty($songs)) $results = $results->merge($songs);
            if(!empty($album)) $results = $results->merge($album);
            if(!empty($artist)) $results = $results->merge($artist);
        @endphp

        @forelse($results as $item)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="card text-center h-100">
                    @if(isset($item->title))
                        <img src="{{ asset('storage/songs/picture/' . $item->image) }}" 
                             alt="{{ $item->title }}" class="card-img-top" style="height:150px; object-fit:cover;">
                        <div class="card-body p-2 d-flex flex-column">
                            <h6 class="card-title mb-2">{{ $item->title }}</h6>
                            <a href="{{ route('playmusic', $item->id) }}" class="btn btn-outline-warning mt-auto">Play Song</a>
                        </div>
                    @elseif(isset($item->album_name))
                        <img src="{{ asset('storage/albums/' . $item->image) }}" 
                             alt="{{ $item->album_name }}" class="card-img-top" style="height:150px; object-fit:cover;">
                        <div class="card-body p-2 d-flex flex-column">
                            <h6 class="card-title mb-2">{{ $item->album_name }}</h6>
                            <a href="{{ route('albumsong', $item->id) }}" class="btn btn-outline-warning mt-auto">View Album</a>
                        </div>
                    @elseif(isset($item->name))
                        <img src="{{ asset('storage/Artists/' . $item->image) }}" 
                             alt="{{ $item->name }}" class="card-img-top" style="height:150px; object-fit:cover;">
                        <div class="card-body p-2 d-flex flex-column">
                            <h6 class="card-title mb-2">{{ $item->name }}</h6>
                            <a href="{{ route('artistsong', $item->id) }}" class="btn btn-outline-warning mt-auto">View Songs</a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-white text-center">No results found.</p>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
