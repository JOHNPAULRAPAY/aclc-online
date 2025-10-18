<?php
session_start();
include '../host/database.php';

$course = $_GET['course'] ?? $_SESSION['course_name'] ?? "";
$year   = $_GET['year'] ?? $_SESSION['year_level'] ?? "";
$subjects = [];

$_SESSION['course_name'] = $course;
$_SESSION['year_level']  = $year;

if($course && $year){
    $stmt = $conn->prepare("SELECT subject_name FROM course_description WHERE course_name = ? AND year_level = ?");
    $stmt->bind_param("si", $course, $year);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        $subjects[] = $row['subject_name'];
    }
    $stmt->close();
}
$conn->close();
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
        max-width: 500px;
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
        margin-bottom: 20px;
        border-bottom: 2px solid #eee;
        display: inline-block;
        padding-bottom: 10px;
    }
    .subject {
        margin: 15px 0;
    }
    .subject a {
        display: inline-block;
        width: 100%;
        max-width: 400px;
        padding: 15px;
        background: #f4f6f9;
        color: #333;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .subject a:hover {
        background: #4267B2;
        color: #fff;
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }
    .course-box p {
        font-size: 16px;
        color: #555;
    }
    .reselect {
        display: inline-block;
        margin-top: 25px;
        background: #4267B2;
        color: #fff;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: bold;
        transition: background 0.3s, transform 0.3s;
    }
    .reselect:hover {
        background: #365899;
        transform: translateY(-3px);
    }
    .course-box {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .subject {
        width: 100%;
        display: flex;
        justify-content: center;
    }
    </style>
</head>
<body>  
    <!-- navagation -->
    <div class="navbar">
        <h1>ACLC Online | Subjects</h1>
        <div class="navlink">
            <a href="../main-page/index.php">Home</a>
            <a href="../chatroom/chat.php">Chatroom</a>
            <a href="../main-page/settings/settings.php">Settings</a>
            <a href="#">Library</a>
            </div>
        </div>
        <div class="course-box">
            <h2>Course Description</h2>
            <?php if(!empty($subjects)): ?>
                <?php foreach($subjects as $subject): ?>
                    <div class="subject">
                        <a href="subject.php?subject=<?= urlencode($subject) ?>">
                            <?= htmlspecialchars($subject) ?>
                        </a>
                    </div>
                <?php endforeach; ?>
             <?php else: ?>
                <p>No subjects found for this course and year level.</p>
                <?php endif; ?>
                <a href="course.php" class="reselect">Return</a>
            </div>
</body>
</html>