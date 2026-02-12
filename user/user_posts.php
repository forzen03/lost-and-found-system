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

$posts_sql = "SELECT * FROM items WHERE user_id=$user_id ORDER BY created_at DESC";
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
  <title>My Posts</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="user_dashboard.php">Lost &amp; Found</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="user_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="user_profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link active" href="user_posts.php">My Posts</a></li>
        <li class="nav-item"><a class="nav-link" href="user_add_post.php">Add Post</a></li>
        <li class="nav-item"><a class="nav-link" href="user_claims.php">My Claims</a></li>
        <li class="nav-item"><a class="nav-link" href="user_item_claims.php">Claims on My Items</a></li>
        <li class="nav-item"><a class="nav-link" href="../posts.php">All Posts</a></li>
        <?php if ($user['role'] === 'admin') { ?>
          <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Admin</a></li>
        <?php } ?>
        <li class="nav-item"><a class="nav-link text-warning" href="../registration/logout.php">Logout</a></li>
        <li class="nav-item ms-lg-3 d-flex align-items-center">
          <img src="../uploads/<?php echo $avatar_image; ?>" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;" alt="Avatar">
          <span class="navbar-text text-white small ms-2">Hello, <?php echo htmlspecialchars($user['name']); ?></span>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">My Posts</h3>
    <a href="user_add_post.php" class="btn btn-success">➕ Add Post</a>
  </div>

  <?php if ($posts_res && mysqli_num_rows($posts_res) > 0) { ?>
    <div class="row g-3">
      <?php while ($row = mysqli_fetch_assoc($posts_res)) { ?>
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm h-100">
            <?php if ($row['image'] != null && $row['image'] != "") { ?>
              <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Item image">
            <?php } ?>
            <div class="card-body">
              <h5 class="card-title mb-1"><?php echo htmlspecialchars($row['title']); ?> <span class="badge bg-secondary text-uppercase ms-1"><?php echo htmlspecialchars($row['type']); ?></span></h5>
              <p class="card-text text-muted mb-2"><?php echo htmlspecialchars($row['description']); ?></p>
              <p class="mb-1"><span class="fw-semibold">Location:</span> <?php echo htmlspecialchars($row['location']); ?></p>
              <p class="mb-2"><span class="fw-semibold">Status:</span> <?php echo $row['status'] != '' ? htmlspecialchars($row['status']) : 'pending'; ?></p>
              <div class="d-flex gap-2">
                <a href="user_edit_post.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-outline-success btn-sm">Edit</a>
                <a href="user_delete_post.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</a>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <div class="alert alert-info" role="alert">No open posts found.</div>
  <?php } ?>
</div>

</body>
</html>