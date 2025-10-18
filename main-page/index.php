<?php
session_start();
include '../host/database.php';  
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="icon" href="../image/unnamed.png" href="logo.png">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fa;
        }

        /* Navbar */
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

        /* Hero section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px;
            background: #fff;
        }

        .hero-text {
            flex: 1;
            max-width: 600px;
        }

        .hero-text h2 {
            font-size: 2.5rem;
            color: #222;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .hero-buttons a {
            display: inline-block;
            margin-right: 15px;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #4267B2;
            color: #fff;
        }

        .btn-primary:hover {
            background: #365899;
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #333;
            border: 1px solid #ccc;
        }

        .btn-secondary:hover {
            background: #ddd;
        }

        /* Right side image */
        .hero-image {
            flex: 1;
            text-align: right;
        }

        .hero-image img {
            max-width: 100%;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
        }

        /* Vision & Mission Section */
        .pledge {
            display: flex;
            gap: 30px;
            padding: 60px;
            justify-content: center;
            align-items: flex-start;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
            flex: 1;
            max-width: 500px;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card h2 {
            color: #4267B2;
        }

        .card p {
            color: #555;
            line-height: 1.6;
        }

        /* Footer */
        footer {
            background: #222;
            color: #aaa;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        footer a {
            color: #ffcc00;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Navagation -->
    <div class="navbar">
        <h1>ACLC Online</h1>
        <div class="navlink">
            <a href="../course/course.php">Courses</a>
            <a href="../chatroom/chat.php">Chatroom</a>
            <a href="settings/settings.php">Settings</a>
            <a href="#">Library</a>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-text">
            <h2>Welcome, <?=htmlspecialchars($_SESSION['user']) ?></h2>
            <p>Anything’s possible when you have the talent.<br>
               Find skilled courses, chat with peers, and explore learning opportunities to help you grow.</p>
            <div class="hero-buttons">
                <a href="explore/explore.php" class="btn-primary">Explore More</a>
                <a href="#" class="btn-secondary">Forums</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="../image/faculty.png" alt="faculty">
        </div>
    </div>

    <!-- Vision & Mission Section -->
    <div class="pledge">
        <div class="card">
            <img src="../image/ama-logo.png" alt="logo" width="120">
            <h2>Vision</h2>
            <p>
                To be the leader and dominant provider of relevant globally recognized information technology-based education and related services in the global market, helping its graduates to live happy, fulfilled professional and personal lives.
            </p>
        </div>
        <div class="card">
            <img src="../image/ama-logo.png" alt="logo" width="120">
            <h2>Mission</h2>
            <p>
                Provide holistic, relevant, quality and globally recognized IT-based education in all levels and disciplines. We aim to produce world-class professionals and leaders responsive to the need of technology International Community: cognizant of the welfare and benefits of others while realizing their potential as productive members of society for the honor and glory of God Almighty.
            </p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2025 ACLC Online | <a href="#">Contact Us</a></p>
    </footer>
</body>
</html>
