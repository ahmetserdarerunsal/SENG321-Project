<?php
session_start();
// Supports FR10: Ensure the user session is active
if (!isset($_SESSION["user"])) { header("Location: login.php"); exit; }

require_once __DIR__ . "/../controllers/NotificationController.php";

$userId = (int)$_SESSION["user"]["id"];
$nc = new NotificationController();
// Handle "Mark all as read" action
if (isset($_GET["read"]) && $_GET["read"] === "all") {
    $nc->markAllRead($userId);
    header("Location: notifications.php");
    exit;
}
// Fetch notification list for the specific Actor (Student/Teacher)
$items = $nc->listForUser($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications</title>
  <link rel="stylesheet" href="/aiExamSystem/assets/css/style.css">
</head>
<body class="page">
<div class="container">
  <div class="topbar">
    <div>
      <h2>Notifications</h2>
      <div class="muted">All system notifications</div>
    </div>
    <div style="display:flex; gap:10px;">
      <a class="btn btn-light" href="?read=all">Mark all read</a>
      <a class="btn btn-light" href="dashboard.php">Back</a>
    </div>
  </div>

  <div class="card">
    <?php if (empty($items)): ?>
      <div class="muted">No notifications.</div>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Status</th>
            <th>Message</th>
            <th>Time</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $n): ?>
          <tr>
            <td><?= (int)$n["is_read"] === 1 ? "Read" : "Unread" ?></td>
            <td><?= htmlspecialchars($n["message"]) ?></td>
            <td><?= htmlspecialchars($n["created_at"]) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
