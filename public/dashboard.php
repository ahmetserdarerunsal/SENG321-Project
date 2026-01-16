<?php
session_start();
// Redirect unauthenticated users to login page
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
// Load notification controller
require_once __DIR__ . "/../controllers/NotificationController.php";

$user = $_SESSION["user"];
$nc = new NotificationController(); // Fetch unread notification count for the user
$unreadCount = $nc->countUnread((int)$user["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - AI Exam System</title>
  <link rel="stylesheet" href="/aiExamSystem/assets/css/style.css">
</head>
<body class="page">
<div class="container">

  <div class="topbar">
    <div>
      <h2>Dashboard</h2>
      <div class="muted">
        Welcome,
        <?= htmlspecialchars($user["first_name"] . " " . $user["last_name"]) ?>
        (<?= htmlspecialchars($user["role"]) ?>)
      </div>
    </div>

    <div style="display:flex; gap:10px; align-items:center;">
      <a class="btn btn-light" href="notifications.php">
        Notifications (<?= (int)$unreadCount ?>)
      </a>

      <a class="btn btn-light"
         href="<?= $user["role"] === "teacher"
            ? "../views/teacher/messages.php"
            : "../views/student/messages.php" ?>">
        Messages
      </a>

      <a class="btn btn-light" href="logout.php">Logout</a>
    </div>
  </div>

  <?php if ($user["role"] === "teacher"): ?>

    <!-- FIRST ROW -->
    <div class="grid">

      <a class="tile" href="../views/teacher/create_exam.php">
        <h3>Create Exam</h3>
        <p class="muted">Create MCQ / Matching / Dialog exam</p>
      </a>

      <a class="tile" href="../views/teacher/class_report.php">
        <h3>Class Report</h3>
        <p class="muted">See results and download PDF/Word reports</p>
      </a>

    </div>

    <!-- SECOND ROW  -->
    <div class="grid">
      <a class="tile" href="../views/teacher/students.php">
        <h3>Students</h3>
        <p class="muted">View all registered students</p>
      </a>
    </div>

  <?php else: ?>

    <div class="grid">

      <a class="tile" href="exams.php">
        <h3>Choose Exam</h3>
        <p class="muted">Select exam type and start</p>
      </a>

      <a class="tile" href="../views/student/my_results.php">
        <h3>My Results</h3>
        <p class="muted">View & download your reports</p>
      </a>

    </div>

  <?php endif; ?>

</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
