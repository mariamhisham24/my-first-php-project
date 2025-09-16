<?php
session_start();
require './config/conn.php';

if (!isset($_SESSION['auth_user'])) {
    header("Location: ./login.php");
    die;
}

if (isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];
    $sql = "SELECT * FROM users WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        }
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $userId = $_POST['user_id'];
    $userName = $_POST['name'];
    $userEmail = $_POST['email'];
    $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $userName, $userEmail, $userId);
    if ($stmt->execute()) {
        header("Location: .");
        die;
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>NTI | PHP & MYSQL</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
<style>
  body { background-color: #f9fafb; }
  nav { background-color: #334155; }
  nav a.nav-link, nav a.navbar-brand, nav span.navbar-text { color: #cbd5e1; }
  nav a.nav-link.active { font-weight: 700; color: #60a5fa; }
  .btn-primary { background-color: #2563eb; border-color: #2563eb; }
  .btn-secondary { background-color: #64748b; border-color: #64748b; color: white; }
  form { background-color: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 0 10px rgb(0 0 0 / 0.1); }
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">NTI Users</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
      </ul>
      <?php if (isset($_SESSION['auth_user'])) { ?>
      <div class="me-2 d-flex align-items-center">
        <span class="navbar-text">Hi, <span class="fw-bold"><?= htmlspecialchars($_SESSION['auth_user']['name']) ?></span></span>
        <form action="./logout.php" method="post" class="d-inline ms-2">
          <button class="btn btn-danger btn-sm" type="submit">Logout</button>
        </form>
      </div>
      <?php } else { ?>
      <div class="me-2">
        <a href="./login.php" class="btn btn-primary btn-sm me-2">Login</a>
        <a href="./register.php" class="btn btn-success btn-sm">Register</a>
      </div>
      <?php } ?>
    </div>
  </div>
</nav>

<div class="container my-5 d-flex justify-content-center">
  <form method="post" class="w-75">
    <h1 class="text-center fw-bold mb-4">Update User</h1>
    <input type="hidden" name="user_id" value="<?= htmlspecialchars($row['id'] ?? '') ?>">
    <div class="mb-3">
      <input type="text" name="name" class="form-control" placeholder="Name" value="<?= htmlspecialchars($row['name'] ?? '') ?>" required />
    </div>
    <div class="mb-3">
      <input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($row['email'] ?? '') ?>" required />
    </div>
    <button type="submit" class="btn btn-primary w-100" name="action" value="update">Update User</button>
    <a href="." class="btn btn-secondary w-100 mt-3">Cancel</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>