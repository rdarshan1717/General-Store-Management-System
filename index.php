<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Store</title>
    <style>
        html{
            scroll-behavior: smooth;
            overflow: hidden;
        }
        .hero-image {
            margin: 0;
            padding: 0;
            position: relative;
            width: 100%;
            height: 520px; /* Adjust the height as needed */
            background-image: url('general3.jpg'); /* Replace with the path to your image */
            background-size: cover;
            background-position: center;
        }
          .bg-text a:link, a:visited {
            background-color:rgba(0, 0, 0, 0.74);
            color: white;
            position: fixed;
            top: 79%;
            left: 71%;        
            z-index: 2;
            padding: 14px 25px;
            border-radius: 78px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
          }
          .bg-text2 a:link, a:visited {
            background-color:rgba(0, 0, 0, 0.74);
            color: white;
            position: fixed;
            top: 79%;
            left: 85%;        
            z-index: 2;
            padding: 14px 25px;
            border-radius: 78px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
          }
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
    <header class="bg-dark text-white text-center py-4 aa">
        <h1>General Store</h1>
    </header>
    
    <div class="hero-image">
    
        <nav class="navbar navbar-expand-lg navbar-light bg-light na">
        <div class="container">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ragistration.php">Ragistration</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
<div class="bg-text">
    <a href="login.php">LOGIN</a>
</div>
<div class="bg-text2">
<a href="ragistration.php">RAGISTER</a>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
</body>
</html>
