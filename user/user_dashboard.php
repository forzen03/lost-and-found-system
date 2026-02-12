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

$total_sql = "SELECT id FROM items WHERE user_id=$user_id";
$total_res = mysqli_query($conn, $total_sql);
$total_posts = $total_res ? mysqli_num_rows($total_res) : 0;

$open_sql = "SELECT id FROM items WHERE user_id=$user_id AND status='open'";
$open_res = mysqli_query($conn, $open_sql);
$open_posts = $open_res ? mysqli_num_rows($open_res) : 0;

$closed_sql = "SELECT id FROM items WHERE user_id=$user_id AND status='closed'";
$closed_res = mysqli_query($conn, $closed_sql);
$closed_posts = $closed_res ? mysqli_num_rows($closed_res) : 0;

$claims_sql = "SELECT id FROM claims WHERE user_id=$user_id";
$claims_res = mysqli_query($conn, $claims_sql);
$claims_count = $claims_res ? mysqli_num_rows($claims_res) : 0;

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
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="user_dashboard.php">Lost &amp; Found</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link active" href="user_dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="user_profile.php">Profile</a></li>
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
                    <img src="../uploads/<?php echo $avatar_image; ?>" class="rounded-circle me-2" style="width:40px;height:40px;object-fit:cover;" alt="Avatar">
                    <span class="navbar-text text-white small">Hello, <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</span>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Profile</h5>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../uploads/<?php echo $avatar_image; ?>" class="rounded-circle" style="width:64px;height:64px;object-fit:cover;" alt="Avatar">
                        <div class="ms-3">
                            <div class="fw-semibold"><?php echo htmlspecialchars($user['username']); ?></div>
                            <div class="text-muted"><?php echo htmlspecialchars($user['email']); ?></div>
                        </div>
                    </div>
                    <p class="mb-1"><span class="fw-semibold">Name:</span> <?php echo htmlspecialchars($user['name']); ?></p>
                    <p class="mb-1"><span class="fw-semibold">Role:</span> <?php echo htmlspecialchars($user['role']); ?></p>
                    <p class="mb-0"><span class="fw-semibold">Joined:</span> <?php echo htmlspecialchars($user['created_at']); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Summary</h5>
                    <div class="row text-center g-3">
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-white"><div class="fw-semibold">Total Posts</div><div class="display-6"><?php echo $total_posts; ?></div></div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-white"><div class="fw-semibold">Open Posts</div><div class="display-6"><?php echo $open_posts; ?></div></div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-white"><div class="fw-semibold">Closed Posts</div><div class="display-6"><?php echo $closed_posts; ?></div></div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border rounded-3 bg-white"><div class="fw-semibold">My Claims</div><div class="display-6"><?php echo $claims_count; ?></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
