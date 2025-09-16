<?php
session_start();
if (isset($_SESSION['auth_user'])) {
    header("Location: .");
    die;
}
require './config/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $userEmail = $_POST['email'];
    $userPassword = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userEmail);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $isPasswordCorrect = password_verify($userPassword, $row['password']);
            if ($isPasswordCorrect) {
                $_SESSION['auth_user'] = [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'isAdmin' => $row['is_admin'],
                ];
                header("Location: .");
                die;
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
    $stmt->close();
    $conn->close();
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
  body { background-color: #e0f2fe; }
  .card { max-width: 400px; margin: 5rem auto; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 0 15px rgb(0 0 0 / 0.1); }
  .btn-primary { background-color: #0284c7; border-color: #0284c7; }
</style>
</head>
<body>
<div class="card bg-white">
  <h1 class="mb-4 text-center fw-bold">Login</h1>
  <?php if (!empty($error)) { ?>
  <div class="alert alert-danger" role="alert">
    <?= htmlspecialchars($error) ?>
  </div>
  <?php } ?>
  <form method="post">
    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="email" name="email" class="form-control" id="email" required />
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" id="password" required />
    </div>
    <div class="mb-3">
      <span>Don't have an account? </span><a href="./register.php">Register</a>
    </div>
    <button type="submit" class="btn btn-primary w-100" name="action" value="login">Login</button>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>