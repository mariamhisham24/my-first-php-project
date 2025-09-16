<?php
session_start();
require './config/conn.php';

$sql = "SELECT * FROM users";
$stmt = $conn->prepare($sql);
if ($stmt->execute()) {
    $result = $stmt->get_result();
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $userId = $_POST['user_id'];
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    if ($stmt->execute()) {
        $_SESSION['success'] = 'User Deleted Successfully';
        header("Location: .");
        die;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>my frist php project</title> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
<style>
  body { background-color: #f0f4f8; }
  nav { background-color: #1e293b; }
  nav a.nav-link, nav a.navbar-brand, nav span.navbar-text { color: #e0e7ff; }
  nav a.nav-link.active { font-weight: 700; color: #a5b4fc; }
  .btn-success { background-color: #4ade80; border-color: #4ade80; }
  .btn-danger { background-color: #f87171; border-color: #f87171; }
  .btn-secondary { background-color: #64748b; border-color: #64748b; color: white; }
  table { background-color: white; }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Users</a>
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

<div class="container my-4">
  <?php if (isset($_SESSION['success'])) { ?>
  <div class="alert alert-success" role="alert">
    <?= htmlspecialchars($_SESSION['success']) ?>
  </div>
  <?php } ?>
  <table class="table table-striped table-hover rounded shadow-sm">
    <caption class="fs-5 fw-semibold">List of users</caption>
    <thead class="table-primary">
      <tr>
        <th scope="col">#</th>
        <th scope="col">Name</th>
        <th scope="col">Email</th>
        <th scope="col">Created At</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php $i = 0; while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <th scope="row"><?= ++$i ?></th>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td>
          <a href="./edit.php?user_id=<?= $row['id'] ?>" class="btn btn-success btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
          <form method="post" class="d-inline" onsubmit="return false;">
            <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
            <input type="hidden" name="action" value="delete">
            <button onclick="deleteConfirm(this)" type="button" class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash-fill"></i></button>
          </form>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
function deleteConfirm(btn) {
  const form = btn.closest('form');
  Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#4ade80',
    cancelButtonColor: '#f87171',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      form.submit();
    }
  });
}
</script>
<?php unset($_SESSION['success']); ?>
</body>
</html>