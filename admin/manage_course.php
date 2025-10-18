<?php
session_start();
include '../host/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login-page/login.php");
    exit();
}

// Fetch distinct course_name + year_level
$course_description = $conn->query("
    SELECT DISTINCT course_name, year_level 
    FROM course_description 
    ORDER BY course_name ASC, year_level ASC
");

// Fetch all subjects
$subjects = $conn->query("
    SELECT id, course_name, subject_name, subject_code, year_level, units 
    FROM course_description 
    ORDER BY course_name ASC, subject_name ASC
");

$allSubjects = [];
while ($sub = $subjects->fetch_assoc()) {
    $allSubjects[] = $sub;
}

// Fetch scheduled courses
$scheduledCourses = $conn->query("
    SELECT course_details.id, 
           course_details.course_name, 
           course_details.course_code, 
           course_description.subject_code, 
           course_description.subject_name, 
           course_details.units,
           course_details.teacher_name, 
           course_details.room, 
           course_details.schedule_day, 
           course_details.schedule_start, 
           course_details.schedule_end, 
           course_description.year_level
    FROM course_details
    LEFT JOIN course_description 
    ON course_details.course_code = course_description.id
    ORDER BY course_details.course_name ASC, 
             course_description.year_level ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Courses</title>
    <link rel="icon" href="../image/admin-icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fb;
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

        /* Main */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f9fbff;
            overflow-y: auto;
        }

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

        .section {
            padding: 25px 40px;
            background: #fff;
            margin: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .section h2{
            text-align: center;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.half {
            width: 48%;
        }
        /* Make all input boxes same width */
        input[type="text"],
        input[type="number"],
        input[type="time"],
        select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .form-group.full-width {
            width: 100%;
        }

        label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        select, input[type="text"], input[type="time"] {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        select:focus, input:focus {
            border-color: #2563eb;
        }

        button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        button:hover { background: #1e3a8a; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px 10px;
            text-align: center;
        }
        th {
            background: #1e40af;
            color: white;
        }

        tr:nth-child(even) { background: #f9fafb; }
        tr:hover { background: #eef2ff; }
    
        .actions {
            display: flex;
            justify-content: center;
            gap: 8px; /* space between Edit and Delete */
        }

        .actions a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            font-weight: bold;
        }

        .actions .edit { background: #22c55e; }
        .actions .edit:hover { background: #15803d; }
        .actions .delete { background: #ef4444; }
        .actions .delete:hover { background: #b91c1c; }

        .main::-webkit-scrollbar {
            width: 8px;
        }
        .main::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .main::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
           
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🖥️ Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_subject.php">➕ Add Subject</a>
    <a href="manage_course.php" class="active">📘 Manage Courses</a>
    <a href="#">💬 Chatroom</a>
    <a href="#">👥 Manage Users</a>
    <a href="setting/setting.php">⚙️ Settings</a>
</div>

<!-- Main -->
<div class="main">
    <div class="navbar">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></h1>
    </div>

    <!-- Add Course -->
    <div class="section">
        <h2>Add Scheduled Course</h2>
        <form action="Mdb_course.php" method="POST">
            <div class="form-group full-width">
                <label>Course:</label>
                <select name="course_name" id="course_name" required>
                    <option value="">Select Course</option>
                    <?php while ($course_details = $course_description->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($course_details['course_name']) ?>">
                            <?= htmlspecialchars($course_details['course_name']) ?> - Year <?= htmlspecialchars($course_details['year_level']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group half">
                <label>Subject:</label>
                <select name="subject_id" id="subject_id" required>
                    <option value="">Select Subject</option>
                </select>
            </div>

            <div class="form-group half">
                <label>Subject Code:</label>
                <input type="text" id="subject_code" name="subject_code" readonly>
            </div>

            <div class="form-group half">
                <label>Units:</label>
                <input type="number" id="subject_units" name="subject_units" min="0" step="1" placeholder="Units"required>
            </div>



            <div class="form-group half">
                <label>Teacher:</label>
                <input type="text" name="teacher_name" placeholder="Teacher Name" required>
            </div>

            <div class="form-group half">
                <label>Room:</label>
                <input type="text" name="room" placeholder="Room" required>
            </div>

            <div class="form-group half">
                <label>Schedule Day:</label>
                <select name="schedule_day" required>
                    <option value="">Select Day</option>
                    <option>Monday</option><option>Tuesday</option><option>Wednesday</option>
                    <option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option>
                </select>
            </div>

            <div class="form-group half">
                <label>Schedule Start:</label>
                <input type="time" name="schedule_start" required>
            </div>
            <div class="form-group half">
                <label>Schedule End:</label>
                <input type="time" name="schedule_end" required>
            </div>

            <div class="form-group full-width" style="text-align:center;">
                <button type="submit"><i class="fa fa-plus"></i> Add Scheduled Course</button>
            </div>
        </form>
    </div>

    <!-- Existing Courses -->
    <div class="section">
        <h2>📚 All Scheduled Courses</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Course / Year Level</th>
                <th>Subject Code</th>
                <th>Subject Name</th>
                <th>Units</th>
                <th>Teacher</th>
                <th>Room</th>
                <th>Day</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>

            <?php if ($scheduledCourses->num_rows > 0): ?>
                <?php while ($course = $scheduledCourses->fetch_assoc()): ?>
                    <tr>
                        <td><?= $course['id'] ?></td>
                        <td><?= htmlspecialchars($course['course_name']) ?> - Year <?= htmlspecialchars($course['year_level']) ?></td>
                        <td><?= htmlspecialchars($course['subject_code'] ?? '') ?></td>
                        <td><?= htmlspecialchars($course['subject_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($course['units'] ?? '') ?></td>
                        <td><?= htmlspecialchars($course['teacher_name']) ?></td>
                        <td><?= htmlspecialchars($course['room']) ?></td>
                        <td><?= htmlspecialchars($course['schedule_day']) ?></td>
                        <td><?= date("g:i A", strtotime($course['schedule_start'])) ?> - <?= date("g:i A", strtotime($course['schedule_end'])) ?></td>
                        <td class="actions">
                            <a href="edit_course.php?id=<?= $course['id'] ?>" class="edit">Edit</a>
                            <a href="delete_course.php?id=<?= $course['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this course?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="10">No scheduled courses found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<script>
    const subjectsData = <?= json_encode($allSubjects) ?>;
    const courseSelect = document.getElementById('course_name');
    const subjectSelect = document.getElementById('subject_id');
    const subjectCodeInput = document.getElementById('subject_code');
    const subjectUnitsInput = document.getElementById('subject_units');

    courseSelect.addEventListener('change', () => {
        const selected = courseSelect.selectedOptions[0];
        if (!selected) return;

        const courseName = selected.value;
        const yearMatch = selected.textContent.match(/Year (\d+)/);
        const yearLevel = yearMatch ? parseInt(yearMatch[1]) : null;

        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
        subjectCodeInput.value = '';
        subjectUnitsInput.value = '';

        subjectsData.forEach(sub => {
            if (sub.course_name === courseName && parseInt(sub.year_level) === yearLevel) {
                const opt = document.createElement('option');
                opt.value = sub.id;
                opt.textContent = sub.subject_name;
                opt.dataset.code = sub.subject_code || '';
                opt.dataset.units = sub.units || '';
                subjectSelect.appendChild(opt);
            }
        });
    });

    subjectSelect.addEventListener('change', () => {
        const selectedOption = subjectSelect.selectedOptions[0];
        subjectCodeInput.value = selectedOption ? selectedOption.dataset.code : '';
        subjectUnitsInput.value = selectedOption ? selectedOption.dataset.units : '';
    });
</script>
</body>
</html>
