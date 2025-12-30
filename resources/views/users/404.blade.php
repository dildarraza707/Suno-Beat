<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 Not Found</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #121212;
        color: #fff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        flex-direction: column;
        text-align: center;
    }

    h1 {
        font-size: 150px;
        font-weight: 900;
        color: #ff00ff;
        margin-bottom: 0;
    }

    h2 {
        font-size: 32px;
        margin: 10px 0 20px;
        font-weight: 700;
        color: #ffffff;
    }

    p {
        font-size: 18px;
        color: #b3b3b3;
        margin-bottom: 30px;
    }

    a.btn {
        display: inline-block;
        padding: 12px 30px;
        background: #ff00ff;
        color: #fff;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    a.btn:hover {
        background: #e600e6;
        transform: scale(1.05);
    }

    /* Small animation for 404 text */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    h1 {
        animation: float 2s infinite;
    }

    /* optional small icon */
    .icon {
        font-size: 50px;
        color: #ff00ff;
        margin-bottom: 20px;
        animation: float 2s infinite;
    }
</style>
</head>
<body>

<div class="icon"><i class="fas fa-music"></i></div>
<h1>404</h1>
<h2>Page Not Found</h2>
<p>Oops! The page you are looking for does not exist.</p>
<a href="{{ url('/') }}" class="btn">Go to Homepage</a>

</body>
</html>
