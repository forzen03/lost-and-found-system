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

$posts_sql = "SELECT items.*, users.name FROM items LEFT JOIN users ON items.user_id = users.id ORDER BY items.created_at DESC";
$posts_res = mysqli_query($conn, $posts_sql);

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
  <title>Manage Posts</title>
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
        <li class="nav-item"><a class="nav-link active" href="posts.php">Manage Posts</a></li>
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
  <h3 class="mb-3">Manage All Posts</h3>

  <?php if ($posts_res && mysqli_num_rows($posts_res) > 0) { ?>
    <div class="row g-3">
      <?php while ($p = mysqli_fetch_assoc($posts_res)) { 
          $status_badge = 'bg-secondary';
          if ($p['status'] === 'open') $status_badge = 'bg-success';
          if ($p['status'] === 'closed') $status_badge = 'bg-dark';
          if ($p['status'] === 'pending') $status_badge = 'bg-warning text-dark';
      ?>
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm h-100">
            <?php if ($p['image'] != null && $p['image'] != "") { ?>
              <img src="../uploads/<?php echo htmlspecialchars($p['image']); ?>" class="card-img-top" alt="Post image">
            <?php } ?>
            <div class="card-body">
              <h6 class="card-title mb-1"><?php echo htmlspecialchars($p['title']); ?> <span class="badge bg-info text-uppercase"><?php echo htmlspecialchars($p['type']); ?></span></h6>
              <p class="card-text text-muted small mb-2"><?php echo htmlspecialchars($p['description']); ?></p>
              <p class="mb-1"><span class="fw-semibold">Posted by:</span> <?php echo htmlspecialchars($p['name']); ?></p>
              <p class="mb-2"><span class="fw-semibold">Location:</span> <?php echo htmlspecialchars($p['location']); ?></p>
              <p class="mb-2"><span class="badge <?php echo $status_badge; ?>">Status: <?php echo $p['status'] ?: 'pending'; ?></span></p>
              <div class="d-flex gap-2 flex-wrap">
                <a href="../sql/admin_delete_post.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</a>
                <?php if ($p['status'] === 'pending' || $p['status'] === '') { ?>
                  <a href="../sql/admin_change_post_status.php?id=<?php echo (int)$p['id']; ?>&status=open" class="btn btn-success btn-sm">Approve</a>
                <?php } else if ($p['status'] === 'open') { ?>
                  <a href="../sql/admin_change_post_status.php?id=<?php echo (int)$p['id']; ?>&status=closed" class="btn btn-secondary btn-sm">Close</a>
                <?php } else { ?>
                  <a href="../sql/admin_change_post_status.php?id=<?php echo (int)$p['id']; ?>&status=open" class="btn btn-outline-success btn-sm">Reopen</a>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <div class="alert alert-info" role="alert">No posts found.</div>
  <?php } ?>
</div>

</body>
</html>