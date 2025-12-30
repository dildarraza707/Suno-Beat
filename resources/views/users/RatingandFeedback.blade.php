<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating & Feedback</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
        body{
           margin: 0;
      background-image: url('{{ asset('picture/photo-1470225620780-dba8ba36b745.jpg') }}'); 
            background-size: cover; 
            background-position: center;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rating-card{
           
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease-in-out;
            background: rgba(255, 255, 255, 0.1);
        }

        @keyframes fadeIn {
            from{opacity:0; transform:translateY(20px);}
            to{opacity:1; transform:translateY(0);}
        }

        .rating-card h2{
            text-align: center;
            margin-bottom: 25px;
            color: #fffefeff;
        }

        .mb-3{
            margin-bottom: 18px;
        }

        label{
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #fdfbfbff;
        }

        select, textarea{
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: 0.3s;
              background: rgba(255, 255, 255, 0.1);
        }

        select:focus,
        textarea:focus{
            outline: none;
            border-color: #764ba2;
            box-shadow: 0 0 0 2px rgba(118,75,162,0.15);
        }

        textarea{
            resize: none;
        }

        .text-danger{
            color: #e74c3c;
            font-size: 13px;
        }

        button{
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .alert-wrapper{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9999;
    display: flex;
    justify-content: center;
    padding: 10px 15px;
}
select, textarea{
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: 0.3s;
    background: rgba(255, 255, 255, 0.1);
    color: #fff; /* text color */
}

/* Placeholder styling */
select::placeholder,
textarea::placeholder {
    color: #ffffffcc;
    font-weight: 600;
    opacity: 1;
}

select option:first-child {
    color: #fff;
    font-weight: 600;
}


    </style>
</head>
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

<body>
    

<!-- TOP ALERT -->
<div class="alert-wrapper">
    <div style="width: fit-content;">
        @if (session('success'))
            <div class="alert alert-success text-center mb-0">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center mb-0">
                {{ session('error') }}
            </div>
        @endif
    </div>
</div>



    <div class="rating-card mt-5">
        <h2>Rate & Feedback</h2>

        <form action="{{route('ratingpost')}}" method="POST">
            @csrf

            <!-- Genre -->
            <div class="mb-3">
    <label>Select Genre</label>

    <select name="genre_id"
        >
        
        <option value="" style="background-color:black; color:white;">
            -- Select Genre --
        </option>

        @foreach($genredata as $genre)
            <option value="{{ $genre->id }}"
                style="background-color:black; color:white;">
                {{ $genre->name }}
            </option>
        @endforeach
    </select>

    @error('genre_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>


            <!-- Rating -->
            <div class="mb-3">
                <label>Rating</label>
                <select name="stars" required>
                    <option value="">-- Select Rating --</option>
                    <option value="1">⭐ 1</option>
                    <option value="2">⭐⭐ 2</option>
                    <option value="3">⭐⭐⭐ 3</option>
                    <option value="4">⭐⭐⭐⭐ 4</option>
                    <option value="5">⭐⭐⭐⭐⭐ 5</option>
                </select>
                @error('stars')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- Comment -->
            <div class="mb-3">
                <label>Feedback</label>
                <textarea name="comment" rows="4" placeholder="Write your feedback..."></textarea>
            </div>

            <button type="submit">Submit Rating</button>
        </form>
    </div>

</body>
</html>
