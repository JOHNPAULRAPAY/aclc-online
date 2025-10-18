<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <style>
          body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fb;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #111;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }
        .sidebar h2 {
            text-align: center;
            color: #ffcc00;
            font-size: 1.4rem;
            margin-bottom: 30px;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin: 5px 0;
            display: block;
            font-weight: bold;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #004aad;
        }

        /* MAIN AREA */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f9fbff;
            overflow-y: auto;
        }

        /* NAVBAR */
        .navbar {
            background: #222;
            color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        .navbar h1 {
            font-size: 1.3rem;
            margin: 0;
        }

        /* REPORT CARD */
        .report-card {
            margin: 40px auto;
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 600px;
        }

        .report-card h3 {
            margin-top: 0;
            color: #004aad;
            font-size: 1.4rem;
        }

        .report-card p {
            color: #555;
            font-size: 1rem;
            line-height: 1.5;
        }

        .report-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background: #004aad;
            color: #fff;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .report-btn:hover {
            background: #003380;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                flex-direction: row;
                overflow-x: auto;
                justify-content: space-around;
            }
            .main {
                flex: 1;
                overflow-y: auto;
            }
        }
    </style>
</head>
<body>
    <!-- navagation -->
    <div class="sidebar">
        <h2>🖥️ Admin Panel</h2>
        <a href="../dashboard.php">🏠 Dashboard</a>
        <a href="#" >➕ Add Subject</a>
        <a href="../manage_course.php">📘 Manage Courses</a>
        <a href="#">💬 Chatroom</a>
        <a href="#">👥 Manage Users</a>
        <a href="#" class="active">⚙️ Settings</a>
    </div>

    <!-- main -->
    <div class="main">
        <div class="navbar">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h1>
        </div>
    

            <!-- REPORT SECTION -->
            <div class="report-card">
                <h3>📄 Generate Report</h3>
                <p>
                    You can generate, view, and download system activity or course-related reports here.
                    Choose a type of report and click the button below.
                </p>
                <button class="report-btn" onclick="window.location.href='report.php'">Generate Report</button>
            </div>
            </div>
    </div>
</body>
</html>