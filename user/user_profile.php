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

$updated = false;
$error = "";
if (isset($_POST['update_profile'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = isset($_POST['password']) ? $_POST['password'] : "";
        if ($name == "" || $email == "") {
                $error = "Name and Email are required";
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
    <title>User Profile</title>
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
                <li class="nav-item"><a class="nav-link active" href="user_profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="user_posts.php">My Posts</a></li>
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
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="../uploads/<?php echo $avatar_image; ?>" class="rounded-circle" style="width:120px;height:120px;object-fit:cover;" alt="Profile">
                    </div>
                    <h5 class="card-title text-center mb-3">Profile Info</h5>
                    <p class="mb-1"><span class="fw-semibold">Username:</span> <?php echo htmlspecialchars($user['username']); ?></p>
                    <p class="mb-1"><span class="fw-semibold">Name:</span> <?php echo htmlspecialchars($user['name']); ?></p>
                    <p class="mb-1"><span class="fw-semibold">Email:</span> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p class="mb-0"><span class="fw-semibold">Role:</span> <?php echo htmlspecialchars($user['role']); ?> — <span class="fw-semibold">Joined:</span> <?php echo htmlspecialchars($user['created_at']); ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Update Profile</h5>
                    <?php if ($updated) { ?>
                        <div class="alert alert-success">Profile updated.</div>
                    <?php } ?>
                    <?php if ($error !== "") { ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php } ?>

                    <form method="post" action="../sql/update_profile.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Profile Image</label>
                            <input type="file" name="profile_image" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password (optional)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="update_profile" class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>