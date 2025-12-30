<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $video->title }}</title>
</head>

<body style="margin:0; background:#0e0e0e; font-family:Arial, Helvetica, sans-serif; color:#fff;">

<div style="max-width:1200px; margin:20px auto; padding:10px; display:flex; justify-content:center;">

    <!-- VIDEO PLAYER FULL WIDTH -->
    <div style="width:100%; background:#1a1a1a; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.6); overflow:hidden; transition: transform 0.3s;">
        
        <video controls autoplay style="width:100%; height:600px; border-radius:12px 12px 0 0; background:#000;">
            <source src="{{ asset('storage/songs/videos/'.$video->file_path) }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div style="padding:20px;">
            <h2 style="margin:0 0 10px; color:#fff; font-size:28px; font-weight:bold;">
                {{ $video->title }}
            </h2>

            <p style="margin:0 0 15px; color:#aaa; font-size:15px;">
                👤 {{ $video->artist_name }}
                &nbsp; • &nbsp;
                <span style="background:#f5c518; color:#000; padding:5px 12px; border-radius:25px; font-weight:bold; font-size:13px;">
                    {{ $video->genre_name }}
                </span>
            </p>

            @if($video->description)
            <p style="color:#ddd; font-size:15px; line-height:1.6; margin-top:10px;">
                {{ $video->description }}
            </p>
            @endif
        </div>
    </div>

</div>

<!-- Hover Effect -->
<style>
div[style*="width:100%"]:hover {
    transform: scale(1.005);
}
video::-webkit-media-controls-panel {
    background-color: #1a1a1a !important;
}
</style>

</body>
</html>
