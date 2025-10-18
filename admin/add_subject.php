<?php
session_start();
include '../host/database.php';

// ADD COURSE
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_course'])) {
    $course_name = trim($_POST['course_name']);
    $year_level  = intval($_POST['year_level']);
    $subjects = explode(',', $_POST['subjects']);
    $subject_codes = explode(',', $_POST['subject_code']);

    if (!empty($course_name) && count($subjects) > 0 && count($subject_codes) > 0) {
        for ($i = 0; $i < count($subjects); $i++) {
            $subject_name = trim($subjects[$i]);
            $subject_code = trim($subject_codes[$i] ?? "");
            if (!empty($subject_name) && !empty($subject_code)) {
                $stmt = $conn->prepare("INSERT INTO course_description (course_name, year_level, subject_name, subject_code) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("siss", $course_name, $year_level, $subject_name, $subject_code);
                $stmt->execute();
                $stmt->close();
            }
        }
        $message = "<div class='msg success'>✅ Course & subjects added successfully!</div>";
    } else {
        $message = "<div class='msg error'>⚠️ Please fill all fields correctly.</div>";
    }
}

// DELETE SUBJECT
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM course_description WHERE id = $delete_id");
    $message = "<div class='msg delete'>🗑️ Subject deleted successfully.</div>";
}

// FETCH EXISTING
$result = $conn->query("SELECT * FROM course_description ORDER BY course_name, year_level, subject_name ASC, subject_code ASC");
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Add Subject</title>

    <!-- 🖥️ Emoji Tab Icon -->
    <link rel="icon" href="data:image/svg+xml,
    <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'>
    <text y='0.9em' font-size='90'>🖥️</text></svg>">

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

        /* CONTAINER */
        .container {
            background: #fff;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            width: 80%;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.4s ease;
        }

        .container h2, .container h3 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        /* FORM */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"], select, textarea {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            width: 100%;
            resize: none;
        }

        button {
            background: #004aad;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background: #003c8a;
            transform: scale(1.02);
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            text-align: left;
        }

        table th, table td {
            border-bottom: 1px solid #ddd;
            padding: 12px;
        }

        table th {
            background: #004aad;
            color: #fff;
        }

        table tr:hover {
            background: #f1f1f1;
        }

        .delete {
            color: #b91c1c;
            font-weight: bold;
            text-decoration: none;
        }

        .delete:hover {
            text-decoration: underline;
            color: #ff0000;
        }

        /* MESSAGE BOX */
        .msg {
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            animation: fadeIn 0.4s ease;
        }
        .msg.success { background: #d1fae5; color: #065f46; border: 1px solid #10b981; }
        .msg.error { background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; }
        .msg.delete { background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; }

       
    </style>
</head>
<body>

    <!-- navagation -->
    <div class="sidebar">
        <h2>🖥️ Admin Panel</h2>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="#" class="active">➕ Add Subject</a>
        <a href="manage_course.php">📘 Manage Courses</a>
        <a href="#">💬 Chatroom</a>
        <a href="#">👥 Manage Users</a>
        <a href="setting/setting.php">⚙️ Settings</a>
    </div>

    <!-- main -->
    <div class="main">
        <div class="navbar">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h1>
        </div>

        <div class="container">
            <h2>Add Subjects to Courses</h2>
            <?= $message ?>

            <form method="POST">
                <label>Course Name (e.g. BSCS, BSAIS)</label>
                <input type="text" name="course_name" required>

                <label>Year Level</label>
                <select name="year_level" required>
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>

                <label>Subjects (comma separated)</label>
                <textarea name="subjects" rows="3" placeholder="e.g. Programming 101, Data Structures" required></textarea>
                
                <label>Subject Codes (comma separated)</label>
                <textarea name="subject_code" rows="3" placeholder="e.g. CS101, CS102" required></textarea>
                
                <button type="submit" name="add_course">➕ Add Course & Subjects</button>
            </form>
        </div>

        <div class="container">
            <h3>Existing Courses & Subjects</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Course</th>
                    <th>Year Level</th>
                    <th>Subject</th>
                    <th>Subject Code</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['course_name']) ?></td>
                    <td><?= $row['year_level'] ?></td>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td><?= htmlspecialchars($row['subject_code']) ?></td>
                    <td><a href="?delete_id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this subject?')">Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
