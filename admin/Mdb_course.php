<?php
session_start();
include '../host/database.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login-page/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject_id   = trim($_POST['subject_id']);
    $course_name   = trim($_POST['course_name']);
    $units = isset($_POST['subject_units']) ? intval($_POST['subject_units']) : 0;
    $schedule_day = $_POST['schedule_day'];
    $schedule_start = $_POST['schedule_start'];
    $schedule_end = $_POST['schedule_end'];
    $room          = trim($_POST['room']);
    $teacher_name  = trim($_POST['teacher_name']);

    $stmt = $conn->prepare("INSERT INTO course_details (course_code, course_name, schedule_day, schedule_start, schedule_end, room, units, teacher_name, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("isssssis", $subject_id , $course_name, $schedule_day, $schedule_start, $schedule_end, $room, $units, $teacher_name);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Subject added successfully!";
    } else {
        $_SESSION['message'] = "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: manage_course.php");
    exit();
} else {
    header("Location: manage_course.php");
    exit();
}