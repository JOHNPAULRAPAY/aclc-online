<?php
session_start();
include '../host/database.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM course_details WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $_SESSION['message'] = "Course deleted successfully!";
}

header("Location: manage_course.php");
exit();
