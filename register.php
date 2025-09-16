<?php
session_start();
if (isset($_SESSION['auth_user'])) {
    header("Location: .");
    die;
}
require './config/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $userName = $_POST['name'];
    $userEmail = $_POST['email'];
    $userPassword = $_POST['password'];
    $hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $userName, $userEmail, $hashedPassword);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: login.php");
    die;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>NTI | PHP & MYSQL</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
<style>
  body { background-color: #fef3c7; }
  .card { max-width: 400px; margin: 5rem auto; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 0 15px rgb(0 0 0 / 0.1); }
  .btn-primary { background-color: #ca8a04; border-color: #ca8a04; }
</style>
</head>
<body>
<div class="card bg-white">
  <h1 class="mb-4 text-center fw-bold">Register</h1>
  <form method="post">
    <div class="mb-3">
      <label for="name" class="form-label">User  Name</label>
      <input type="text" name="name" class="form-control" id="name" required />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="email" name="email" class="form-control" id="email" required />
      <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" id="password" required />
    </div>
    <button type="submit" class="btn btn-primary w-100" name="action" value="register">Register</button>
  </form>
</div>
</body>
</html>