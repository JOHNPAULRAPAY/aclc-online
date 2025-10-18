<?php
session_start();
include '../host/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../main-page/login.php");
    exit();
}

$s_course_name = $_SESSION['course_name'];
$s_year_level  = $_SESSION['year_level'];

$subject_name = $_GET['subject'] ?? '';

$sql = "SELECT 
            course_description.subject_code, 
            course_description.subject_name, 
            course_details.units,
            course_details.teacher_name, 
            course_details.room, 
            course_details.schedule_day, 
            course_details.schedule_start, 
            course_details.schedule_end
        FROM course_description
        LEFT JOIN course_details 
            ON course_details.course_code = course_description.id  
        WHERE course_description.course_name = ? 
          AND course_description.year_level = ?
          AND course_description.subject_name = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sis", $s_course_name, $s_year_level, $subject_name);
$stmt->execute();
$result = $stmt->get_result();

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Details</title>
    <link rel="icon" href="../image/unnamed.png" href="unnamed.png">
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
    .course-box {
        max-width: 1000px;
        margin: 50px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        padding: 40px;
        text-align: center;
    }
    .course-box h2 {
        font-size: 26px;
        color: #333;
        margin-bottom: 30px;
        border-bottom: 2px solid #eee;
        display: inline-block;
        padding-bottom: 10px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    th, td {
        padding: 14px 10px;
        text-align: center;
    }
    th {
        background-color: #4267B2;
        color: #fff;
        font-size: 15px;
        letter-spacing: 0.5px;
    }
    tr:nth-child(even) {
        background-color: #f9fbff;
    }
    tr:nth-child(odd) {
        background-color: #ffffff;
    }
    td {
        color: #333;
        font-size: 14px;
        border-bottom: 1px solid #ddd;
    }
    .tba {
        color: #999;
        font-style: italic;
        font-weight: 500;
    }
    .btn-back {
        display: inline-block;
        text-decoration: none;
        background: #4267B2;
        color: #fff;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: bold;
        transition: background 0.3s ease, transform 0.3s ease;
    }
    .btn-back:hover {
        background: #365899;
        transform: translateY(-3px);
    }
    @media (max-width: 768px) {
        .course-box {
            padding: 25px;
        }
        table {
            font-size: 13px;
        }
        th, td {
            padding: 10px 5px;
        }
        .btn-back {
            width: 100%;
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    }
    </style>
</head>
<body>
    <!-- navagation -->
    <div class="navbar">
        <h1>ACLC Online | Details</h1>
        <div class="navlink">
            <a href="../main-page/index.php">Home</a>
            <a href="../chatroom/chat.php">Chatroom</a>
            <a href="../main-page/settings/settings.php">Settings</a>
            <a href="#">Library</a>
            </div>
        </div>
        <div class="course-box">
            <h2>Subject Details</h2>
            <table>
                <tr>
                    <th>Subject Code</th>
                    <th>Subject Name</th>
                    <th>Units</th>
                    <th>Teacher</th>
                    <th>Room</th>
                    <th>Day</th>
                    <th>Time</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['subject_code']) ?></td>
                        <td><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td><?= $row['units'] ? htmlspecialchars($row['units']) : "<span class='tba'>TBA</span>" ?></td>
                        <td><?= $row['teacher_name'] ? htmlspecialchars($row['teacher_name']) : "<span class='tba'>TBA</span>" ?></td>
                        <td><?= $row['room'] ? htmlspecialchars($row['room']) : "<span class='tba'>TBA</span>" ?></td>
                        <td><?= $row['schedule_day'] ? htmlspecialchars($row['schedule_day']) : "<span class='tba'>TBA</span>" ?></td>
                        <td>
                            <?php 
                            if ($row['schedule_start'] && $row['schedule_end']) {
                                echo date("g:i A", strtotime($row['schedule_start'])) 
                                    . " - " . 
                                    date("g:i A", strtotime($row['schedule_end']));
                            } else {
                                echo "<span class='tba'>TBA</span>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
            <a href="sub_select.php?course=<?= urlencode($s_course_name) ?>&year=<?= urlencode($s_year_level) ?>" class="btn-back">
                ← Return
            </a>
        </div>
</body>
</html>