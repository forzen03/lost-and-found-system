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

$claims_sql = "SELECT claims.*, items.title, users.name FROM claims LEFT JOIN items ON claims.item_id = items.id LEFT JOIN users ON claims.user_id = users.id WHERE claims.status='pending' ORDER BY claims.created_at DESC";
$claims_res = mysqli_query($conn, $claims_sql);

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
  <title>Manage Claims</title>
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
        <li class="nav-item"><a class="nav-link" href="users.php">Manage Users</a></li>
        <li class="nav-item"><a class="nav-link" href="posts.php">Manage Posts</a></li>
        <li class="nav-item"><a class="nav-link active" href="claims.php">Manage Claims</a></li>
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
  <h3 class="mb-3">Manage Claims</h3>
  <div class="alert alert-info mb-4" role="alert">
    <i>Showing pending claims only. Approved/rejected claims are removed from this view.</i>
  </div>

  <?php if ($claims_res && mysqli_num_rows($claims_res) > 0) { ?>
    <div class="list-group">
      <?php while ($c = mysqli_fetch_assoc($claims_res)) { ?>
        <div class="list-group-item">
          <div class="d-flex w-100 justify-content-between align-items-start">
            <h6 class="mb-1">Item: <?php echo htmlspecialchars($c['title']); ?></h6>
            <small class="text-muted"><?php echo htmlspecialchars($c['created_at']); ?></small>
          </div>
          <p class="mb-2"><span class="fw-semibold">Claimed by:</span> <?php echo htmlspecialchars($c['name']); ?></p>
          <p class="mb-2"><span class="fw-semibold">Message:</span> <?php echo htmlspecialchars($c['message']); ?></p>
          <div class="mb-2">
            <span class="badge bg-warning text-dark">Status: PENDING</span>
          </div>
          <?php if ($c['status'] === 'pending') { ?>
            <div class="d-flex gap-2">
              <a href="../sql/admin_approve_claim.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-success btn-sm">✓ Approve</a>
              <a href="../sql/admin_reject_claim.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-outline-danger btn-sm">✗ Reject</a>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <div class="alert alert-success" role="alert">No pending claims found.</div>
  <?php } ?>
</div>

</body>
</html>