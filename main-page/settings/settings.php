<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <link rel="icon" href="../../image/unnamed.png" href="logo.png">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .settings-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
            max-width: 500px;
            text-align: center;
        }

        h2 {
            margin-bottom: 15px;
            color: #333;
        }

        p {
            color: #666;
            margin-bottom: 30px;
        }

        .settings-container a {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .settings-container a:first-of-type {
            background: #4267B2;
            color: white;
        }

        .settings-container a:first-of-type:hover {
            background: #365899;
        }
        .settings-container a:last-of-type {
            background: #ff4d4d;
            color: white;
        }

        .settings-container a:last-of-type:hover {
            background: #cc0000;
        }
    </style>
</head>
<body>
    <div class="settings-container">
        <h2>⚙️ Settings Page</h2>
        <p>Here you can update your settings.</p>
        <a href="../index.php">Back to Home</a> 
        <a href="../../login-page/index.php">Log out</a>
    </div>
</body>
</html>
