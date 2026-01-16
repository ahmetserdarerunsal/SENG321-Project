<?php
session_start();
require_once __DIR__ . "/../controllers/AuthController.php";

// Redirect if already logged in
if (isset($_SESSION["user"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Handle authentication request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $auth = new AuthController();
    if ($auth->login($email, $password)) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - AI Exam System</title>

  <!-- RELATIVE PATH (xampp / server fark etmez) -->
  <link rel="stylesheet" href="/aiExamSystem/assets/css/style.css">
</head>
<body class="page">

<div class="card">
  <h1>AI Exam System</h1>
  <p class="muted">Login to continue</p>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" class="form">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button class="btn" type="submit">Login</button>
  </form>

  <!-- REGISTER LINK -->
  <p class="muted" style="margin-top:12px;">
    Don’t have an account?
    <a class="link" href="register.php">Register</a>
  </p>
</div>

<script src="../assets/js/app.js"></script>
</body>
</html>
