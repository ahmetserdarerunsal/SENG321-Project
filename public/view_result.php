<?php
session_start();
// Start session and ensure user is authenticated
// Redirect unauthenticated users to login page
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit; }
if ($_SESSION["user"]["role"] !== "student") { header("Location: unauthorized.php"); exit; }

require_once __DIR__ . "/../controllers/ResultController.php";

$examId = (int)($_GET["exam_id"] ?? 0);
$rc = new ResultController();
$result = $rc->getStudentResult((int)$_SESSION["user"]["id"], $examId);

if (!$result) die("Result not found.");      // Allow access only to student users
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Result</title>
 <link rel="stylesheet" href="/aiExamSystem/assets/css/style.css">
</head>
<body class="page">
<div class="container">
  <div class="topbar">
    <div>
      <h2>Result</h2>
      <div class="muted"><?= htmlspecialchars($result["exam_title"]) ?></div>
    </div>
    <a class="btn btn-light" href="dashboard.php">Back</a>
  </div>

  <div class="card">
    <div class="score">Score: <b><?= (int)$result["score"] ?></b>/100</div>
    <div class="feedback">
      <h3>Feedback</h3>
      <p><?= nl2br(htmlspecialchars($result["feedback"])) ?></p>
    </div>
    <div class="muted">Submitted at: <?= htmlspecialchars($result["submitted_at"]) ?></div>
  </div>
</div>
</body>
</html>
