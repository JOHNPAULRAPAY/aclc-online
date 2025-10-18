<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses</title>
    <link rel="icon" href="../image/unnamed.png" href="unnamed.png">
    <style>
        body{
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fa;
        }
        .navbar{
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
        .navbar h1{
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
        .navlink a:hover{
            color: #ffcc00;
        }
        .details {
            text-align: center;
            padding: 50px 20px;
            background: #f9fbff;
        }
        .page-title {
            font-size: 26px;
            margin-bottom: 10px;
            color: #222;
        }
        .subtitle {
            font-size: 16px;
            margin-bottom: 40px;
            color: #666;
        }
        .selection-box {
            display: flex;
            justify-content: center;
            flex-wrap: wrap; 
            gap: 40px;
        }
        .selection {
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            width: 220px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .selection:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .selection h2 {
            margin-bottom: 15px;
            font-size: 20px;
            color: #4267B2;
            border-bottom: 2px solid #eee;
            padding-bottom: 8px;
        }
        .selection ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .selection ul li {
            margin: 12px 0;
        }
        .selection ul li a {
            display: block;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            background: #f4f6f9;
            color: #333;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .selection ul li a:hover {
            background: #4267B2;
            color: #fff;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
<!--navagation -->
    <div class="navbar">
        <h1>ACLC Online | Courses</h1>
        <div class="navlink">
        <a href="../main-page/index.php">Home</a>
        <a href="../chatroom/chat.php">Chatroom</a>
        <a href="../main-page/settings/settings.php">Settings</a>
        <a href="#">library</a>
        </div>
    </div>
     <!-- Course & Year Section -->
     <div class="details">
        <h2 class="page-title">Select Your Course</h2>
        <p class="subtitle">Choose your enrolled Course</p>
        <main>
            <div class="selection-box">
                <div class="selection">
                    <h2>Course</h2>
                    <ul id="course-list">
                        <li><a href="#" data-course="BSAIS">BSAIS</a></li>
                        <li><a href="#" data-course="BSCS">BSCS</a></li>
                        <li><a href="#" data-course="BSEntrep">BSEntrep</a></li>
                        <li><a href="#" data-course="ICT">ICT</a></li>
                    </ul>
                </div>
            </div>
        </main>
    </div>
    <script>
        const courseLinks = document.querySelectorAll('#course-list a');
        courseLinks.forEach(link => {
            link.addEventListener('click', function (e){
                e.preventDefault();
                const selectedCourse = this.dataset.course;

                window.location.href = `year-level.php?course=${selectedCourse}`;
            });
        });
    </script>
</body>
</html>