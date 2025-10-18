<?php 
session_start();
include '../host/database.php';
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chatroom</title>
    <link rel="icon" href="../image/unnamed.png" href="logo.png">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fa;
        }
       .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background: #222;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar h1 {
            margin: 0;
            font-size: 1.5rem;
        }

        .navlink a {
            margin-left: 20px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }

        .navlink a:hover {
            color: #ffcc00;
        }
        
    </style>
</head>
<body>
    <!-- Navagation -->
    <div class="navbar">
        <h1>ACLC Online | Chatroom</h1>
        <div class="navlink">
            <a href="../main-page/index.php">Home</a>
            <a href="../course/course.php">Course</a>
            <a href="../main-page/settings/settings.php">Settings</a>
            <a href="#">Library</a>
        </div>
    </div>
    <div>
        <h2 style="text-align: center; margin-top: 50px;">Welcome to the Chatroom</h2>
        <p style="text-align: center;">Stay tuned for updates and new functionalities.</p>
    </div>
    
</body>
</html>