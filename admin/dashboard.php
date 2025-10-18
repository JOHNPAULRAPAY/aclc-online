<?php
session_start();
include '../host/database.php';

// Security: Allow only admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login-page/login.php");
    exit();
}

// Example stats (you can replace these with SQL queries)
$total_students = 120;
$total_courses = 4;
$total_subjects = 32;
$total_messages = 87;
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Dashboard</title>
    <link rel="icon" href="data:image/svg+xml,
    <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'>
    <text y='0.9em' font-size='90'>🖥️</text></svg>">    
<style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fa;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar */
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

        /* Main  */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f5f7fa;
        }

        /* Navbar */
        .navbar {
            background: #222;
            color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            font-size: 1.4rem;
            margin: 0;
        }
        .navbar .logout {
            background: #b91c1c;
            color: #fff;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .navbar .logout:hover {
            background: #9b1414;
        }

        /* Dashboard Content */
        .content {
            padding: 30px;
            overflow-y: auto;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            margin: 0;
            color: #333;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .card p {
            font-size: 28px;
            color: #004aad;
            font-weight: bold;
        }

        /* Table Section */
        .table-section {
            background: #fff;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .table-section h2 {
            margin-top: 0;
            color: #004aad;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #004aad;
            color: #fff;
        }
        tr:hover {
            background: #f1f5ff;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>🖥️ Admin Panel</h2>
        <a href="#" class="active">🏠 Dashboard</a>
        <a href="add_subject.php">➕ Add Subject</a>
        <a href="manage_course.php">📘 Manage Courses</a>
        <a href="#">💬 Chatroom</a>
        <a href="#">👥 Manage Users</a>
        <a href="setting/setting.php">⚙️ Settings</a>
    </div>

    <!-- Main Section -->
    <div class="main">
        <div class="navbar">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h1>
            <a href="../login-page/index.php" class="logout">Logout</a>
        </div>

        <div class="content">
            <div class="cards">
                <div class="card">
                    <h3>Total Students</h3>
                    <p><?= $total_students ?></p>
                </div>
                <div class="card">
                    <h3>Total Courses</h3>
                    <p><?= $total_courses ?></p>
                </div>
                <div class="card">
                    <h3>Total Subjects</h3>
                    <p><?= $total_subjects ?></p>
                </div>
                <div class="card">
                    <h3>Chat Messages</h3>
                    <p><?= $total_messages ?></p>
                </div>
            </div>

            <div class="table-section">
                <h2>Recent Students</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Status</th>
                    </tr>
                    <tr>
                        <td>202501</td>
                        <td>Juan Dela Cruz</td>
                        <td>BSCS</td>
                        <td>3rd Year</td>
                        <td><span style="color:green;font-weight:bold;">Active</span></td>
                    </tr>
                    <tr>
                        <td>202502</td>
                        <td>Maria Santos</td>
                        <td>BSAIS</td>
                        <td>2nd Year</td>
                        <td><span style="color:orange;font-weight:bold;">Pending</span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
