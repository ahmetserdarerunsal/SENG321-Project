<?php
session_start();  // Script for exam selection interface
// Supports FR10: Restrict access to authorized sessions
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit; }
if ($_SESSION["user"]["role"] !== "student") { header("Location: unauthorized.php"); exit; }

require_once __DIR__ . "/../controllers/ExamController.php";

$ec = new ExamController();
$type = $_GET["type"] ?? "mcq"; // Supports FR2: Navigation between MCQ, Matching, and Dialog types
if (!in_array($type, ["mcq","matching","dialog"])) $type = "mcq";

$exams = $ec->listExamsByType($type);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Choose Exam</title>
  <link rel="stylesheet" href="/aiExamSystem/assets/css/style.css">
</head>
<body class="page">
<div class="container">
  <div class="topbar">
    <div>
      <h2>Choose Exam Type</h2>
      <div class="muted">Select one of three exam types</div>
    </div>
    <a class="btn btn-light" href="dashboard.php">Back</a>
  </div>

  <div class="card">
    <div class="form-inline">
      <a class="btn btn-light" href="?type=mcq">MCQ</a>
      <a class="btn btn-light" href="?type=matching">Matching</a>
      <a class="btn btn-light" href="?type=dialog">Dialog</a>
    </div>

    <hr>

    <?php if (empty($exams)): ?>
      <div class="muted">No exams available for this type yet.</div>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Exam</th>
            <th>Type</th>
            <th>Created</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($exams as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e["title"]) ?></td>
            <td><?= htmlspecialchars(strtoupper($e["exam_type"])) ?></td>
            <td><?= htmlspecialchars($e["created_at"]) ?></td>
            <td><a class="link" href="take_exam.php?exam_id=<?= (int)$e["id"] ?>">Start</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
