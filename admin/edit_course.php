<?php
session_start();
include '../host/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login-page/login.php");
    exit();
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_course.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch existing course details
$query = $conn->prepare("
    SELECT course_details.*, 
           course_description.subject_name, 
           course_description.subject_code, 
           course_description.course_name AS course_base_name, 
           course_description.year_level
    FROM course_details
    LEFT JOIN course_description 
        ON course_details.course_code = course_description.id
    WHERE course_details.id = ?
");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Course not found.'); window.location.href='manage_course.php';</script>";
    exit();
}

$course = $result->fetch_assoc();

// Fetch all subjects for dropdown
$subjects = $conn->query("SELECT id, course_name, subject_name, subject_code, year_level FROM course_description ORDER BY course_name ASC, subject_name ASC");
$allSubjects = [];
while ($sub = $subjects->fetch_assoc()) {
    $allSubjects[] = $sub;
}

// Handle update on form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject_id = $_POST['subject_id'];
    $teacher_name = $_POST['teacher_name'];
    $room = $_POST['room'];
    $units = $_POST['units'];
    $schedule_day = $_POST['schedule_day'];
    $schedule_start = $_POST['schedule_start'];
    $schedule_end = $_POST['schedule_end'];

    $update = $conn->prepare("
        UPDATE course_details 
        SET course_code=?, teacher_name=?, room=?, units=?, schedule_day=?, schedule_start=?, schedule_end=? 
        WHERE id=?
    ");
    $update->bind_param("ississsi", $subject_id, $teacher_name, $room, $units, $schedule_day, $schedule_start, $schedule_end, $id);

    if ($update->execute()) {
        echo "<script>alert('Course updated successfully!'); window.location.href='manage_course.php';</script>";
    } else {
        echo "<script>alert('Error updating course.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Course</title>
    <link rel="icon" href="../image/admin-icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fb;
            display: flex;
            height: 100vh;
        }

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

        .main {
            flex: 1;
            background: #fff;
            padding: 30px 50px;
            overflow-y: auto;
        }

        h1 {
            color: #1e40af;
            margin-bottom: 20px;
        }

        form {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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

        .form-group.third {
            width: 31%;
        }

        .form-group.full-width {
            width: 100%;
        }

        label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        select, input[type="text"], input[type="number"], input[type="time"] {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }

        button:hover {
            background: #1e3a8a;
        }

        .back-btn {
            background: #6b7280;
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: #4b5563;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🖥️ Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_subject.php">➕ Add Subject</a>
    <a href="manage_course.php" class="active">📘 Manage Courses</a>
    <a href="#">💬 Chatroom</a>
    <a href="#">👥 Manage Users</a>
    <a href="setting/setting.php">⚙️ Settings</a>
</div>

<div class="main">
    <h1><i class="fa fa-edit"></i> Edit Scheduled Course</h1>

    <form method="POST">
        <!-- Subject -->
        <div class="form-group full-width">
            <label>Subject:</label>
            <select name="subject_id" required>
                <?php foreach ($allSubjects as $sub): ?>
                    <option value="<?= $sub['id'] ?>" 
                        <?= ($sub['id'] == $course['course_code']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sub['course_name']) ?> - 
                        <?= htmlspecialchars($sub['subject_name']) ?> 
                        (<?= htmlspecialchars($sub['subject_code']) ?>) 
                        - Year <?= htmlspecialchars($sub['year_level']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Teacher / Room / Units -->
        <div class="form-group third">
            <label>Teacher:</label>
            <input type="text" name="teacher_name" value="<?= htmlspecialchars($course['teacher_name']) ?>" required>
        </div>

        <div class="form-group third">
            <label>Room:</label>
            <input type="text" name="room" value="<?= htmlspecialchars($course['room']) ?>" required>
        </div>

        <div class="form-group third">
            <label>Units:</label>
            <input type="number" name="units" min="0" value="<?= htmlspecialchars($course['units']) ?>" required>
        </div>

        <!-- Schedule -->
        <div class="form-group half">
            <label>Schedule Day:</label>
            <select name="schedule_day" required>
                <?php
                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                foreach ($days as $day) {
                    $selected = ($day == $course['schedule_day']) ? 'selected' : '';
                    echo "<option $selected>$day</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group half">
            <label>Schedule Start:</label>
            <input type="time" name="schedule_start" value="<?= htmlspecialchars($course['schedule_start']) ?>" required>
        </div>

        <div class="form-group half">
            <label>Schedule End:</label>
            <input type="time" name="schedule_end" value="<?= htmlspecialchars($course['schedule_end']) ?>" required>
        </div>

        <!-- Buttons -->
        <div class="form-group full-width" style="text-align:center;">
            <button type="submit"><i class="fa fa-save"></i> Update Course</button><br><br>
            <a href="manage_course.php" class="back-btn"><i class="fa fa-arrow-left"></i> Cancel</a>
        </div>
    </form>
</div>

</body>
</html>
