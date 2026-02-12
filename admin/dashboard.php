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

$total_users_sql = "SELECT id FROM users";
$total_users_res = mysqli_query($conn, $total_users_sql);
$total_users = $total_users_res ? mysqli_num_rows($total_users_res) : 0;

$total_posts_sql = "SELECT id FROM items";
$total_posts_res = mysqli_query($conn, $total_posts_sql);
$total_posts = $total_posts_res ? mysqli_num_rows($total_posts_res) : 0;

$pending_posts_sql = "SELECT id FROM items WHERE status='pending' OR status=''";
$pending_posts_res = mysqli_query($conn, $pending_posts_sql);
$pending_posts = $pending_posts_res ? mysqli_num_rows($pending_posts_res) : 0;

$open_posts_sql = "SELECT id FROM items WHERE status='open'";
$open_posts_res = mysqli_query($conn, $open_posts_sql);
$open_posts = $open_posts_res ? mysqli_num_rows($open_posts_res) : 0;

$closed_posts_sql = "SELECT id FROM items WHERE status='closed'";
$closed_posts_res = mysqli_query($conn, $closed_posts_sql);
$closed_posts = $closed_posts_res ? mysqli_num_rows($closed_posts_res) : 0;

$claims_sql = "SELECT id FROM claims";
$claims_res = mysqli_query($conn, $claims_sql);
$total_claims = $claims_res ? mysqli_num_rows($claims_res) : 0;

$pending_claims_sql = "SELECT id FROM claims WHERE status='pending'";
$pending_claims_res = mysqli_query($conn, $pending_claims_sql);
$pending_claims = $pending_claims_res ? mysqli_num_rows($pending_claims_res) : 0;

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
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="users.php">Manage Users</a></li>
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
  <h3 class="mb-4">Admin Dashboard</h3>
  
  <div class="row g-3">
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Total Users</h6>
          <div class="display-4 text-primary"><?php echo $total_users; ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Total Posts</h6>
          <div class="display-4 text-info"><?php echo $total_posts; ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Pending Posts</h6>
          <div class="display-4 text-warning"><?php echo $pending_posts; ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Open Posts</h6>
          <div class="display-4 text-success"><?php echo $open_posts; ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Closed Posts</h6>
          <div class="display-4 text-secondary"><?php echo $closed_posts; ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Total Claims</h6>
          <div class="display-4 text-info"><?php echo $total_claims; ?></div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <h6 class="card-title text-muted mb-2">Pending Claims</h6>
          <div class="display-4 text-danger"><?php echo $pending_claims; ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>