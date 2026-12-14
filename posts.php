<?php
include "config.php";

$uid = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$user = null;
if ($uid > 0) {
    $u_sql = "SELECT * FROM users WHERE id=$uid";
    $u_res = mysqli_query($conn, $u_sql);
    if ($u_res && mysqli_num_rows($u_res) > 0) {
        $user = mysqli_fetch_assoc($u_res);
    }
}

$q = isset($_GET['q']) ? $_GET['q'] : "";
$location = isset($_GET['location']) ? $_GET['location'] : "";

$items_sql = "SELECT * FROM items WHERE status='open'";
if ($q != "") {
    $items_sql .= " AND (title LIKE '%$q%' OR description LIKE '%$q%')";
}
if ($location != "") {
    $items_sql .= " AND location='$location'";
}
$items_sql .= " ORDER BY created_at DESC";
$items_res = mysqli_query($conn, $items_sql);

$claimed_msg = "";
if (isset($_POST['claim_item'])) {
    if ($uid == 0) {
        $claimed_msg = "Please login to claim.";
    } else {
        header("Location: sql/claim_post.php?from=posts");
        exit();
    }
}

$error_msg = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'own_post') {
        $error_msg = "You cannot claim your own post.";
    } else if ($_GET['error'] == 'duplicate') {
        $error_msg = "You already claimed this item. Check your claims status in 'My Claims'.";
    }
}

$success_msg = "";
if (isset($_GET['success'])) {
    if ($_GET['success'] == 'claimed') {
        $success_msg = "Claim submitted successfully! The admin will review it soon.";
    }
}

// 3-) Program Structure Improvement:
//Orginial Code : 
// $avatar_image = 'default.jpg';
// if (isset($_SESSION['image']) && $_SESSION['image'] !== '') {
//   $avatar_image = htmlspecialchars($_SESSION['image']);
// } else if (isset($_SESSION['image']) && $_SESSION['image'] === '') {
//   $avatar_image = 'default.jpg';
// } else {
//   $avatar_image = 'default.jpg';
// }

//Improved Code :
$avatar_image = !empty($_SESSION['image'])
    ? htmlspecialchars($_SESSION['image'])
    : 'default.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>All Posts</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Lost &amp; Found</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link active" href="posts.php">All Posts</a></li>
        <?php if ($user) { ?>
          <?php if ($user['role'] === 'admin') { ?>
            <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin</a></li>
          <?php } else { ?>
            <li class="nav-item"><a class="nav-link" href="user/user_dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="user/user_posts.php">My Posts</a></li>
            <li class="nav-item"><a class="nav-link" href="user/user_claims.php">My Claims</a></li>
          <?php } ?>
          <li class="nav-item"><a class="nav-link text-warning" href="registration/logout.php">Logout</a></li>
          <li class="nav-item ms-lg-3 d-flex align-items-center">
            <img src="uploads/<?php echo $avatar_image; ?>" class="rounded-circle me-2" style="width:40px;height:40px;object-fit:cover;" alt="Avatar">
            <span class="navbar-text text-white small">Hello, <?php echo htmlspecialchars($user['name']); ?></span>
          </li>
        <?php } else { ?>
          <li class="nav-item"><a class="nav-link" href="registration/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="registration/register.php">Register</a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  <h3 class="mb-3">All Posts (Open)</h3>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form method="get" action="posts.php" class="row g-3">
        <div class="col-md-5">
          <label class="form-label">Search</label>
          <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" class="form-control" placeholder="Search by title or description">
        </div>
        <div class="col-md-4">
          <label class="form-label">Location</label>
          <select name="location" class="form-select">
            <option value="">All Locations</option>
            <option value="Department" <?php if ($location==='Department') { echo 'selected'; } ?>>Department</option>
            <option value="Gym" <?php if ($location==='Gym') { echo 'selected'; } ?>>Gym</option>
            <option value="library" <?php if ($location==='library') { echo 'selected'; } ?>>Library</option>
            <option value="parking" <?php if ($location==='parking') { echo 'selected'; } ?>>Parking</option>
          </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <button type="submit" class="btn btn-success w-100">Search</button>
        </div>
      </form>
    </div>
  </div>

  <?php if ($error_msg !== "") { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error:</strong> <?php echo htmlspecialchars($error_msg); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php } ?>
  <?php if ($success_msg !== "") { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong>Success:</strong> <?php echo htmlspecialchars($success_msg); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php } ?>
  <?php if ($claimed_msg !== "") { ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
      <?php echo htmlspecialchars($claimed_msg); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php } ?>

  <?php if ($items_res && mysqli_num_rows($items_res) > 0) { ?>
    <div class="row g-3">
      <?php while ($row = mysqli_fetch_assoc($items_res)) { ?>
        <div class="col-md-6 col-lg-4">
          <div class="card shadow-sm h-100">
            <?php if ($row['image'] != null && $row['image'] != "") { ?>
              <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Item image">
            <?php } ?>
            <div class="card-body">
              <h5 class="card-title mb-1"><?php echo htmlspecialchars($row['title']); ?> <span class="badge bg-secondary text-uppercase ms-1"><?php echo htmlspecialchars($row['type']); ?></span></h5>
              <p class="card-text text-muted mb-2"><?php echo htmlspecialchars($row['description']); ?></p>
              <p class="mb-2"><span class="fw-semibold">Location:</span> <?php echo htmlspecialchars($row['location']); ?></p>
              <?php if ($uid > 0) { ?>
                <form method="post" action="sql/claim_post.php">
                  <input type="hidden" name="claim_item" value="1">
                  <input type="hidden" name="item_id" value="<?php echo (int)$row['id']; ?>">
                  <div class="input-group input-group-sm mb-2">
                    <input type="text" name="message" class="form-control" placeholder="Your message" required>
                  </div>
                  <button type="submit" class="btn btn-success btn-sm w-100">Claim This Item</button>
                </form>
              <?php } else { ?>
                <a href="registration/login.php" class="btn btn-outline-success btn-sm w-100">Login to Claim</a>
              <?php } ?>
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