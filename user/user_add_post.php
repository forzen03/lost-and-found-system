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

$error = "";

if (isset($_POST['create'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $location = $_POST['location'];

    if ($title == "" || $description == "" || ($type != "lost" && $type != "found") || $location == "") {
        $error = "Please fill all fields correctly.";
    }
}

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
  <title>Add Post</title>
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
        <li class="nav-item"><a class="nav-link" href="user_posts.php">My Posts</a></li>
        <li class="nav-item"><a class="nav-link active" href="user_add_post.php">Add Post</a></li>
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
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="mb-4">Add Post</h3>
          <?php if ($error != "") { ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
          <?php } ?>

          <form method="post" action="../sql/add_post.php" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Title</label>
              <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Type</label>
              <select name="type" class="form-select">
                <option value="lost">Lost</option>
                <option value="found">Found</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Location</label>
              <select name="location" class="form-select">
                <option value="none">None</option>
                <option value="Department">Department</option>
                <option value="Gym">Gym</option>
                <option value="library">Library</option>
                <option value="parking">Parking</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Image (optional)</label>
              <input type="file" name="image" class="form-control">
            </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
              <a href="user_posts.php" class="btn btn-outline-secondary">Cancel</a>
              <button type="submit" name="create" class="btn btn-success">Post</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>