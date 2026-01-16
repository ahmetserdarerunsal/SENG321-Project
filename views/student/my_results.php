<?php
session_start();
// Redirect unauthenticated users to login page
if (!isset($_SESSION["user"])) {
    header("Location: ../../public/login.php");
    exit;
}
// Allow access only to student users
if ($_SESSION["user"]["role"] !== "student") {
    header("Location: ../../public/unauthorized.php");
    exit;
}
// Load database configuration
require_once __DIR__ . "/../../config/database.php";
// Establish database connection
$db = Database::connect();
$studentId = (int)$_SESSION["user"]["id"];
// Retrieve all exam results for the logged-in student
$stmt = $db->prepare(
  "SELECT r.exam_id, e.title AS exam_title, r.score, r.submitted_at
   FROM results r
   JOIN exams e ON e.id = r.exam_id
   WHERE r.user_id = ?
   ORDER BY r.id DESC"
);
$stmt->bind_param("i", $studentId);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Results</title>
  <link rel="stylesheet" href="/aiExamSystem/assets/css/style.css">
</head>
<body class="page">

<div class="container">
  <div class="topbar">
    <div>
      <h2>My Results</h2>
      <div class="muted">All your submissions</div>
    </div>
    <a class="btn btn-light" href="../../public/dashboard.php">Back</a>
  </div>

  <div class="card">
    <?php if (empty($rows)): ?>
      <div class="muted">No results yet.</div>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Exam</th>
            <th>Score</th>
            <th>Date</th>
            <th>Report</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r["exam_title"]) ?></td>
            <td><b><?= (int)$r["score"] ?></b>/100</td>
            <td><?= htmlspecialchars($r["submitted_at"]) ?></td>
            <td>
              <a class="btn btn-light"
                 href="../../public/download_student_report.php?format=pdf&exam_id=<?= (int)$r["exam_id"] ?>">
                 PDF
              </a>
              <a class="btn btn-light"
                 href="../../public/download_student_report.php?format=word&exam_id=<?= (int)$r["exam_id"] ?>">
                 Word
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
