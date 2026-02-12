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

$claims_sql = "SELECT * FROM claims WHERE user_id=$user_id ORDER BY created_at DESC";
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
    <title>My Claims</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="user_dashboard.php">Lost &amp; Found</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="user_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="user_profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="user_posts.php">My Posts</a></li>
        <li class="nav-item"><a class="nav-link" href="user_add_post.php">Add Post</a></li>
        <li class="nav-item"><a class="nav-link" href="user_item_claims.php">Claims on My Items</a></li>
        <li class="nav-item"><a class="nav-link" href="../posts.php">All Posts</a></li>
        <?php if ($user['role'] === 'admin') { ?>
            <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Admin</a></li>
        <?php } ?>
        <li class="nav-item"><a class="nav-link text-warning" href="../registration/logout.php">Logout</a></li>
        <li class="nav-item ms-lg-3 d-flex align-items-center">
          <img src="../uploads/<?php echo $avatar_image; ?>" class="rounded-circle me-2" style="width:40px;height:40px;object-fit:cover;" alt="Avatar">
            <span class="navbar-text text-white small">Hello, <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</span>
        </li>
      </ul>
    </div>
  </div>
  </nav>

<div class="container my-4">
  <div class="row">
    <div class="col-12">
      <h3 class="mb-3">My Claims</h3>

      <?php if ($claims_res && mysqli_num_rows($claims_res) > 0) { ?>
        <div class="list-group">
          <?php while ($c = mysqli_fetch_assoc($claims_res)) { 
              $item_title = '';
              $it_sql = "SELECT title FROM items WHERE id=" . (int)$c['item_id'];
              $it_res = mysqli_query($conn, $it_sql);
              if ($it_res && mysqli_num_rows($it_res) > 0) {
                  $it_row = mysqli_fetch_assoc($it_res);
                  $item_title = $it_row['title'];
              }

              // Admin status badge
              $status_label = 'Pending';
              $status_class = 'bg-secondary';
              if ($c['status'] === 'approved') { $status_label = 'Approved'; $status_class = 'bg-success'; }
              if ($c['status'] === 'rejected') { $status_label = 'Rejected'; $status_class = 'bg-danger'; }

              // Poster decision badge
              $poster_label = 'N/A';
              $poster_class = 'bg-dark';
              if ($c['status'] === 'approved') {
                  if ($c['poster_decision'] === 'pending') { $poster_label = 'Pending'; $poster_class = 'bg-warning text-dark'; }
                  if ($c['poster_decision'] === 'accepted') { $poster_label = 'Accepted'; $poster_class = 'bg-success'; }
                  if ($c['poster_decision'] === 'rejected') { $poster_label = 'Rejected'; $poster_class = 'bg-danger'; }
              }
          ?>
            <div class="list-group-item">
              <div class="d-flex w-100 justify-content-between align-items-start">
                <h6 class="mb-1">Item: <?php echo htmlspecialchars($item_title); ?></h6>
                <small class="text-muted">Created: <?php echo htmlspecialchars($c['created_at']); ?></small>
              </div>
              <p class="mb-2">Message: <?php echo htmlspecialchars($c['message']); ?></p>
              <div class="d-flex gap-2">
                <span class="badge <?php echo $status_class; ?>">Admin: <?php echo $status_label; ?></span>
                <span class="badge <?php echo $poster_class; ?>">Poster: <?php echo $poster_label; ?></span>
              </div>
            </div>
          <?php } ?>
        </div>
      <?php } else { ?>
        <div class="alert alert-info" role="alert">
          No claims found.
        </div>
      <?php } ?>
    </div>
  </div>
</div>

</body>
</html>