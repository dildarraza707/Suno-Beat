<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Player</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <style>
        :root {
            --bg-primary: #0C0C1A;
            --bg-secondary: #101020;
            --text-primary: #FFFFFF;
            --text-secondary: #C8C8C8;
            --accent-primary: #FF5BCB;
            --accent-secondary: #C7A2FF;
            --accent-tertiary: #FFD95A;
            --progress-bg: #2A2A3A;
            --button-bg: #1A1A2E;
            --shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            --glow: 0 0 15px rgba(199, 162, 255, 0.5);
            --spacing-small: 8px;
            --spacing-medium: 16px;
            --spacing-large: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        /* Add floating particles background effect */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 91, 203, 0.15) 0%, transparent 20%),
                radial-gradient(circle at 80% 70%, rgba(199, 162, 255, 0.15) 0%, transparent 20%),
                radial-gradient(circle at 50% 50%, rgba(255, 217, 90, 0.1) 0%, transparent 30%);
            z-index: -1;
        }

        /* Top Navigation Bar */
        .top-nav {
            display: flex;
            justify-content: space-between;
            padding: var(--spacing-medium);
            background-color: var(--bg-secondary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .nav-left, .nav-right {
            display: flex;
            gap: var(--spacing-medium);
        }

        .nav-button {
            background: none;
            border: none;
            color: var(--text-primary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .nav-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: var(--glow);
        }

        .nav-button.active {
            color: var(--accent-primary);
            box-shadow: 0 0 10px rgba(255, 91, 203, 0.5);
        }

        .material-icons {
            font-size: 24px;
        }

        /* Main Content Container */
        .player-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: var(--spacing-large);
            overflow-y: auto;
        }

        /* View Toggle */
        .view-toggle {
            display: flex;
            gap: var(--spacing-medium);
            margin-bottom: var(--spacing-large);
            background-color: rgba(26, 26, 46, 0.6);
            padding: 4px;
            border-radius: 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .view-button {
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: var(--spacing-small);
            padding: var(--spacing-small) var(--spacing-medium);
            border-radius: 20px;
            transition: all 0.3s;
        }

        .view-button.active {
            color: var(--text-primary);
            background: linear-gradient(45deg, var(--accent-primary), var(--accent-secondary));
            box-shadow: 0 0 10px rgba(255, 91, 203, 0.3);
        }

        /* Album Artwork View */
        .album-view {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .album-artwork {
            width: 80%;
            max-width: 400px;
            aspect-ratio: 1;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3), var(--glow);
            margin-bottom: var(--spacing-large);
            transition: transform 0.3s;
            position: relative;
        }

        .album-artwork::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 91, 203, 0.2), rgba(199, 162, 255, 0.2));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .album-artwork:hover {
            transform: scale(1.02);
        }

        .album-artwork:hover::before {
            opacity: 1;
        }

        .album-artwork img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Gramophone View */
        .gramophone-view {
            display: none;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .gramophone-container {
            position: relative;
            width: 80%;
            max-width: 400px;
            height: 400px;
            margin-bottom: var(--spacing-large);
            perspective: 1000px;
        }

        .gramophone {
            position: absolute;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
        }

        /* Base */
        .gramophone-base {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 70%;
            height: 40px;
            background: linear-gradient(180deg, #3a3a4a, #1a1a2a);
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
        }

        /* Turntable */
        .gramophone-turntable {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 60%;
            background: linear-gradient(45deg, #111 25%, #222 25%, #222 50%, #111 50%, #111 75%, #222 75%, #222);
            background-size: 20px 20px;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .record {
            width: 90%;
            height: 90%;
            border-radius: 50%;
            background: linear-gradient(45deg, #111 25%, #222 25%, #222 50%, #111 50%, #111 75%, #222 75%, #222);
            background-size: 15px 15px;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .record-label {
            width: 35%;
            height: 35%;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-secondary), var(--accent-primary));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-small);
            color: var(--text-primary);
            text-align: center;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .record-label .song-title {
            font-weight: 700;
            font-size: 10px;
            margin-bottom: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
        }

        .record-label .song-artist {
            font-size: 8px;
            color: rgba(255, 255, 255, 0.8);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
        }

        .record-center {
            width: 8%;
            height: 8%;
            border-radius: 50%;
            background-color: #222;
            position: absolute;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.5);
        }

        /* Tonearm */
        .gramophone-tonearm {
            position: absolute;
            bottom: 120px;
            right: 30%;
            width: 120px;
            height: 8px;
            background: linear-gradient(90deg, #4a4a5a, #2a2a3a);
            border-radius: 4px;
            transform-origin: right center;
            transform: rotate(-30deg);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            transition: transform 1s ease-in-out;
        }

        .gramophone-tonearm.playing {
            transform: rotate(-10deg);
        }

        .tonearm-base {
            position: absolute;
            right: -10px;
            top: -10px;
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #5a5a6a, #3a3a4a);
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        .tonearm-head {
            position: absolute;
            left: -5px;
            top: -5px;
            width: 18px;
            height: 18px;
            background: linear-gradient(135deg, #7a7a8a, #5a5a6a);
            border-radius: 50%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        /* Horn */
        .gramophone-horn {
            position: absolute;
            top: 50px;
            right: 15%;
            width: 100px;
            height: 120px;
            transform: rotate(-15deg);
        }

        .horn-connector {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 40px;
            background: linear-gradient(180deg, #6a6a7a, #4a4a5a);
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        .horn-body {
            position: absolute;
            bottom: 35px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 80px;
            background: linear-gradient(180deg, #6a6a7a, #4a4a5a);
            clip-path: polygon(50% 0%, 100% 100%, 0% 100%);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        .horn-opening {
            position: absolute;
            bottom: 110px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 40px;
            background: linear-gradient(180deg, #8a8a9a, #6a6a7a);
            border-radius: 50% 50% 0 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        /* Animations */
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .record.spinning {
            animation: spin 3s linear infinite;
        }

        @keyframes hornGlow {
            0% { box-shadow: 0 0 5px rgba(255, 91, 203, 0.3); }
            50% { box-shadow: 0 0 15px rgba(255, 91, 203, 0.7); }
            100% { box-shadow: 0 0 5px rgba(255, 91, 203, 0.3); }
        }

        .gramophone.playing .horn-opening {
            animation: hornGlow 2s infinite;
        }

        /* Track Info */
        .track-info {
            text-align: center;
            margin-bottom: var(--spacing-large);
        }

        .track-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: var(--spacing-small);
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 10px rgba(255, 91, 203, 0.3);
        }

        .track-artist {
            font-size: 16px;
            color: var(--text-secondary);
        }

        /* Main Controls */
        .main-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 400px;
            margin-bottom: var(--spacing-large);
        }

        .control-button {
            background: none;
            border: none;
            color: var(--text-primary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 var(--spacing-medium);
            transition: all 0.2s;
        }

        .control-button:hover {
            transform: scale(1.1);
            color: var(--accent-secondary);
        }

        .control-button:active {
            transform: scale(0.95);
        }

        .play-button {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            color: var(--text-primary);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), var(--glow);
            margin: 0 var(--spacing-large);
        }

        .play-button .material-icons {
            font-size: 36px;
        }

        /* Progress Bar */
        .progress-container {
            width: 100%;
            max-width: 400px;
            margin-bottom: var(--spacing-large);
        }

        .progress-bar {
            height: 6px;
            background-color: var(--progress-bg);
            border-radius: 3px;
            margin-bottom: var(--spacing-small);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
            border-radius: 3px;
            width: 30%;
            position: relative;
            box-shadow: 0 0 10px rgba(255, 91, 203, 0.5);
        }

        .progress::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            background-color: var(--accent-tertiary);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(255, 217, 90, 0.5);
        }

        .time-info {
            display: flex;
            justify-content: space-between;
            color: var(--text-secondary);
            font-size: 12px;
        }

        /* Social & Action Buttons */
        .action-buttons {
            display: flex;
            gap: var(--spacing-medium);
            margin-bottom: var(--spacing-large);
        }

        .action-button {
            display: flex;
            align-items: center;
            gap: var(--spacing-small);
            padding: var(--spacing-small) var(--spacing-medium);
            background-color: var(--button-bg);
            border: none;
            border-radius: 20px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .action-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .action-button .material-icons {
            font-size: 18px;
        }

        .action-button span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Bottom Section */
        .bottom-section {
            text-align: center;
            padding: var(--spacing-medium);
            font-size: 14px;
            color: var(--text-secondary);
        }

        /* Animation for music playing */
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), var(--glow);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4), 0 0 20px rgba(255, 91, 203, 0.7);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), var(--glow);
            }
        }

        .playing .play-button {
            animation: pulse 2s infinite;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .album-artwork, .gramophone-container {
                width: 90%;
            }
            
            .main-controls {
                max-width: 300px;
            }
            
            .progress-container {
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <header class="top-nav">
        <div class="nav-left">
            <button class="nav-button" id="back-btn">
                <span class="material-icons"><a href="{{route('index')}}" style="text-decoration:none; color:white">arrow_back</a></span>
            </button>
            <button class="nav-button" id="queue-btn">
                <span class="material-icons">queue_music</span>
            </button>
        </div>
        <div class="nav-right">
            <button class="nav-button" id="view-toggle-btn">
                <span class="material-icons">album</span>
            </button>
            <button class="nav-button" id="cast-btn">
                <span class="material-icons">cast</span>
            </button>
            <button class="nav-button" id="menu-btn">
                <span class="material-icons">more_vert</span>
            </button>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="player-container">
        <!-- View Toggle -->
        

        <!-- Album Artwork View -->
        <div class="album-view" id="album-view">
            <!-- Album Artwork -->
            <div class="album-artwork">
                <img src="{{ asset('storage/songs/picture/' . $songdata->image) }}"  alt="Album Artwork">
            </div>

            <!-- Track Info -->
            <div class="track-info">
                <h2 class="track-title">{{$songdata->title}}</h2>
                <p class="track-artist ">{{$songdata->artist->name}}</p>
               <audio controls autoplay="autoplay">
                    <source src="{{ asset('storage/songs/audio/' . $songdata->file_path) }}">
                </audio>
            </div>
        </div>

        <!-- Gramophone View -->
        <div class="gramophone-view" id="gramophone-view">
            <!-- Gramophone -->
            <div class="gramophone-container">
                <div class="gramophone" id="gramophone">
                    <!-- Base -->
                    <div class="gramophone-base"></div>
                    
                    <!-- Turntable with Record -->
                    <div class="gramophone-turntable">
                        <div class="record" id="record">
                            <div class="record-label">
                                <div class="song-title">Sahiba</div>
                                <div class="song-artist">Arijit Singh</div>
                            </div>
                            <div class="record-center"></div>