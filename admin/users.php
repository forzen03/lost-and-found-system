<?php
include "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../registration/login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$user_sql = "SELECT * FROM users WHERE id=$user_id";
$user_res = mysqli_query($conn, $user_sql);
$user = null;
if ($user_res && mysqli_num_rows($user_res) > 0) {
    $user = mysqli_fetch_assoc($user_res);
} else {
    echo "User not found.";
    exit();
}

if ($user['role'] != 'admin') {
    echo "Access denied. Admin only.";
    exit();
}

$users_sql = "SELECT * FROM users ORDER BY created_at DESC";
$users_res = mysqli_query($conn, $users_sql);

$avatar_image = 'default.jpg';
if (isset($_SESSION['image']) && $_SESSION['image'] !== '') {
  $avatar_image = htmlspecialchars($_SESSION['image']);
} else if (isset($_SESSION['image']) && $_SESSION['image'] === '') {
  $avatar_image = 'default.jpg';
} else {
  $avatar_image = 'default.jpg';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="users.php">Manage Users</a></li>
        <li class="nav-item"><a class="nav-link" href="posts.php">Manage Posts</a></li>
        <li class="nav-item"><a class="nav-link" href="claims.php">Manage Claims</a></li>
        <li class="nav-item"><a class="nav-link" href="../posts.php">All Posts</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="../registration/logout.php">Logout</a></li>
        <li class="nav-item ms-lg-3 d-flex align-items-center">
          <img src="../uploads/<?php echo $avatar_image; ?>" class="rounded-circle me-2" style="width:40px;height:40px;object-fit:cover;" alt="Avatar">
          <span class="navbar-text text-white small">Hello, <?php echo htmlspecialchars($user['name']); ?></span>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Manage Users</h3>
    <a href="../registration/register.php" class="btn btn-primary">➕ Add User</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Joined</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($users_res && mysqli_num_rows($users_res) > 0) { ?>
              <?php while ($u = mysqli_fetch_assoc($users_res)) { ?>
                <tr>
                  <td><?php echo (int)$u['id']; ?></td>
                  <td><?php echo htmlspecialchars($u['username']); ?></td>
                  <td><?php echo htmlspecialchars($u['name']); ?></td>
                  <td><?php echo htmlspecialchars($u['email']); ?></td>
                  <td><span class="badge <?php echo $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary'; ?>"><?php echo htmlspecialchars($u['role']); ?></span></td>
                  <td><?php echo htmlspecialchars($u['created_at']); ?></td>
                  <td>
                    <a href="edit_user.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                    <a href="../sql/admin_delete_user.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?')">Delete</a>
                  </td>
                </tr>
              <?php } ?>
            <?php } else { ?>
              <tr>
                <td colspan="7" class="text-center text-muted">No users found</td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</body>
</html>