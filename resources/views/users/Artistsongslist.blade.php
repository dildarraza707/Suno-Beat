<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Streams - Music Player</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #1db954;
            --dark-bg: #121212;
            --darker-bg: #181818;
            --card-bg: #282828;
            --text-primary: #ffffff;
            --text-secondary: #b3b3b3;
            --hover-bg: #333333;
            --accent: #1ed760;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-bottom: 90px; /* Space for footer player */
            overflow-x: hidden;
        }

       

        /* Hero Section */
        .hero-section {
            background: linear-gradient(to bottom, #535353, var(--dark-bg));
            padding: 30px;
            display: flex;
            gap: 30px;
            transform-style: preserve-3d;
            transform: rotateX(2deg);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            transition: transform 0.5s ease;
        }

        .hero-section:hover {
            transform: rotateX(0deg) translateZ(10px);
        }

        .cover-image {
            width: 230px;
            height: 230px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.7);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            transform: translateZ(20px);
        }

        .cover-image:hover {
            transform: translateZ(30px) rotateY(5deg);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.8);
        }

        .hero-info {
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            transform: translateZ(10px);
        }

        .playlist-type {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .playlist-title {
            font-size: 72px;
            font-weight: 900;
            margin-bottom: 15px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .playlist-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 30px;
        }

        .playlist-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            background: none;
            border: none;
            color: var(--text-primary);
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 20px;
            transition: all 0.2s ease;
            transform: translateZ(5px);
        }

        .btn:hover {
            transform: translateZ(15px) scale(1.05);
        }

        .btn-primary {
            background-color: var(--primary-color);
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 25px;
        }

        .btn-primary:hover {
            background-color: var(--accent);
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .btn-icon:hover {
            background-color: rgba(0, 0, 0, 0.7);
        }

        /* Navigation Tabs */
        .nav-tabs {
            padding: 0 30px;
            margin-top: 20px;
            display: flex;
            gap: 30px;
            border-bottom: 1px solid var(--hover-bg);
        }

        .nav-tab {
            padding: 10px 0;
            color: var(--text-secondary);
            cursor: pointer;
            position: relative;
            transition: color 0.2s ease;
        }

        .nav-tab:hover {
            color: var(--text-primary);
        }

        .nav-tab.active {
            color: var(--text-primary);
            font-weight: 700;
        }

        .nav-tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: var(--primary-color);
        }

        /* Track List */
        .track-list {
            padding: 20px 30px;
        }

        .track-header {
            display: grid;
            grid-template-columns: 16px 1fr 2fr 1fr 100px 60px;
            gap: 16px;
            padding: 10px 0;
            color: var(--text-secondary);
            font-size: 14px;
            font-weight: 700;
            border-bottom: 1px solid var(--hover-bg);
            margin-bottom: 10px;
        }

        .track-row {
            display: grid;
            grid-template-columns: 16px 1fr 2fr 1fr 100px 60px;
            gap: 16px;
            padding: 10px 0;
            border-radius: 5px;
            transition: background-color 0.2s ease;
            align-items: center;
            transform-style: preserve-3d;
            transform: translateZ(0);
        }

        .track-row:hover {
            background-color: var(--hover-bg);
            transform: translateZ(10px);
        }

        .track-row.playing {
            background-color: rgba(29, 185, 84, 0.1);
        }

        .track-number {
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .track-row.playing .track-number {
            color: var(--primary-color);
        }

        .play-icon {
            display: none;
            color: var(--primary-color);
        }

        .track-row:hover .track-number,
        .track-row.playing .track-number {
            display: none;
        }

        .track-row:hover .play-icon,
        .track-row.playing .play-icon {
            display: block;
        }

        .track-title {
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .explicit-badge {
            background-color: var(--hover-bg);
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 700;
        }

        .track-artist {
            color: var(--text-secondary);
        }

        .track-year {
            color: var(--text-secondary);
        }

        .track-duration {
            color: var(--text-secondary);
        }

        .like-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
            transition: color 0.2s ease;
        }

        .like-btn:hover {
            color: var(--text-primary);
        }

        .like-btn.liked {
            color: var(--primary-color);
        }

        /* Related Songs Section */
        .related-songs {
            margin-top: 30px;
            padding: 20px 30px;
            background-color: var(--darker-bg);
            border-radius: 10px;
            transform-style: preserve-3d;
            transform: translateZ(-10px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .related-header {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--hover-bg);
        }

        .related-track {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-radius: 5px;
            transition: background-color 0.2s ease;
            transform-style: preserve-3d;
            transform: translateZ(0);
        }

        .related-track:hover {
            background-color: var(--hover-bg);
            transform: translateZ(5px);
        }

        .related-track-cover {
            width: 50px;
            height: 50px;
            margin-right: 15px;
            border-radius: 4px;
        }

        .related-track-info {
            flex: 1;
        }

        .related-track-title {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .related-track-artist {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .related-track-duration {
            color: var(--text-secondary);
            margin-right: 15px;
        }

        .related-track-actions {
            display: flex;
            gap: 10px;
        }

        /* Footer Player */
        .footer-player {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 90px;
            background-color: var(--darker-bg);
            border-top: 1px solid var(--hover-bg);
            display: flex;
            align-items: center;
            padding: 0 20px;
            z-index: 1000;
            transform-style: preserve-3d;
            transform: translateZ(50px);
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.5);
        }

        .now-playing {
            display: flex;
            align-items: center;
            width: 30%;
        }

        .now-playing-cover {
            width: 56px;
            height: 56px;
            margin-right: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .now-playing-info {
            flex: 1;
        }

        .now-playing-title {
            font-weight: 500;
            margin-bottom: 5px;
        }

        .now-playing-artist {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .now-playing-like {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
            margin-left: 15px;
        }

        .now-playing-like:hover {
            color: var(--text-primary);
        }

        .now-playing-like.liked {
            color: var(--primary-color);
        }

        .player-controls {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 40%;
            max-width: 700px;
        }

        .control-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .control-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
        }

        .control-btn:hover {
            color: var(--text-primary);
        }

        .control-btn.play-pause {
            background-color: var(--text-primary);
            color: var(--dark-bg);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .control-btn.play-pause:hover {
            background-color: var(--primary-color);
        }

        .progress-container {
            display: flex;
            align-items: center;
            width: 100%;
            gap: 10px;
        }

        .progress-time {
            color: var(--text-secondary);
            font-size: 12px;
            min-width: 40px;
        }

        .progress-bar {
            flex: 1;
            height: 4px;
            background-color: var(--hover-bg);
            border-radius: 2px;
            position: relative;
            cursor: pointer;
        }

        .progress {
            height: 100%;
            background-color: var(--text-primary);
            border-radius: 2px;
            width: 30%;
            position: relative;
        }

        .progress::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
            background-color: var(--text-primary);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .progress-bar:hover .progress::after {
            opacity: 1;
        }

        .player-extras {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            width: 30%;
            gap: 15px;
        }

        .extra-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
        }

        .extra-btn:hover {
            color: var(--text-primary);
        }

        .volume-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .volume-bar {
            width: 100px;
            height: 4px;
            background-color: var(--hover-bg);
            border-radius: 2px;
            position: relative;
            cursor: pointer;
        }

        .volume {
            height: 100%;
            background-color: var(--text-primary);
            border-radius: 2px;
            width: 70%;
            position: relative;
        }

        .volume::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
            background-color: var(--text-primary);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .volume-bar:hover .volume::after {
            opacity: 1;
        }

        /* 3D Animation for playing track */
        @keyframes rotate3d {
            0% {
                transform: rotateY(0deg);
            }
            100% {
                transform: rotateY(360deg);
            }
        }

        .playing-indicator {
            display: none;
            width: 14px;
            height: 14px;
            margin-right: 10px;
        }

        .track-row.playing .playing-indicator {
            display: flex;
            gap: 2px;
            align-items: flex-end;
        }

        .playing-indicator span {
            width: 3px;
            height: 14px;
            background-color: var(--primary-color);
            animation: sound-wave 0.5s infinite alternate;
        }

        .playing-indicator span:nth-child(2) {
            animation-delay: 0.1s;
        }

        .playing-indicator span:nth-child(3) {
            animation-delay: 0.2s;
        }

        @keyframes sound-wave {
            0% {
                height: 4px;
            }
            100% {
                height: 14px;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .playlist-title {
                font-size: 48px;
            }

            .track-header {
                display: none;
            }

            .track-row {
                grid-template-columns: 1fr 60px;
            }

            .track-number,
            .track-artist,
            .track-year,
            .track-duration {
                display: none;
            }

            .footer-player {
                flex-direction: column;
                height: auto;
                padding: 10px;
            }

            .now-playing,
            .player-controls,
            .player-extras {
                width: 100%;
            }

            .player-extras {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    
    <div class="perspective-container">
        
        <!-- Hero Section -->
        <div class="hero-section">
            
        <img 
src="{{ asset('storage/Artists/' . ($songdata->first()->artist->image ?? 'default.png')) }}"
alt="{{ $songdata->first()->artist->name ?? 'Unknown Artist' }}"
style="height:400px; width:400px; object-fit:cover;">



            <div class="hero-info">
                <div class="playlist-type">Playlist</div>
                <h1 class="playlist-title"> Songs by {{ $songdata->first()->artist->name ?? 'Unknown Artist' }}</h1>
                <div class="playlist-meta">
                    <span><i class="fas fa-user"></i> Spotify</span>
                    <span>882 Followers</span>
                    <span>29 tracks</span>
                    <span>2 hr 15 min</span>
                </div>
                <div class="action-buttons">
                    
                       
                    <h3 id="playAllBtn" style="background-color: #ff00ff; color: white; padding: 10px; border-radius: 10px;">
    Enjoy Music
</h3>

                    
                   
                </div>
            </div>
        </div>

       <div class="container mt-5">
    <h2 class="text-white mb-4">
       
    </h2>

   <div style="overflow-x:auto; width:100%; padding:10px 0;">
    <table style="width:100%; border-collapse:collapse; text-align:center; color:white; font-family:Arial, sans-serif;">
        <thead style="background-color:#1c1c1c;">
            <tr>
                <th style="padding:6px; width:30px;">#</th>
                <th style="padding:6px; text-align:left; width:150px;">Title</th>
                <th style="padding:6px; width:120px;" class="d-none d-md-table-cell">Album</th>
                <th style="padding:6px; width:120px;" class="d-none d-md-table-cell">Genre</th>
                <th style="padding:6px; width:60px;" class="d-none d-lg-table-cell">Year</th>
                <th style="padding:6px; width:160px;">Audio</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($songdata as $index => $song)
                <tr style="background-color:#222; border-bottom:1px solid #333; transition:background 0.3s;">
                    <!-- ID -->
                    <td style="padding:4px;">{{ $index + 1 }}</td>

                    <!-- Title -->
                    <td style="padding:4px; text-align:left; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-weight:500;">
                        {{ $song->title }}
                    </td>

                    <!-- Album (hide on small) -->
                    <td style="padding:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:#b3b3b3;" class="d-none d-md-table-cell">
                        {{ $song->album->name ?? 'N/A' }}
                    </td>

                    <!-- Genre (hide on small) -->
                    <td style="padding:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:#b3b3b3;" class="d-none d-md-table-cell">
                        {{ $song->genre->name ?? 'N/A' }}
                    </td>

                    <!-- Year (hide on md & small) -->
                    <td style="padding:4px; color:#b3b3b3;" class="d-none d-lg-table-cell">
                        {{ $song->year ?? 'N/A' }}
                    </td>

                    <!-- Audio -->
                    <td style="padding:4px;">
                        <audio controls style="width:100%; max-width:160px; min-width:120px; outline:none; background-color:#333; border-radius:5px;">
                            <source src="{{ asset('storage/songs/audio/' . $song->file_path) }}" type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding:6px; color:white; text-align:center;">No songs found for this artist.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


    <!-- Footer Player -->
    
    </body>
    </html>
       