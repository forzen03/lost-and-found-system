<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lost &amp; Found</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Lost &amp; Found</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="posts.php">All Posts</a></li>
                <?php 
                $uid = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
                $user = null;
                if ($uid > 0) {
                        $u_sql = "SELECT * FROM users WHERE id=$uid";
                        $u_res = mysqli_query($conn, $u_sql);
                        if ($u_res && mysqli_num_rows($u_res) > 0) {
                                $user = mysqli_fetch_assoc($u_res);
                        }
                }
                ?>
                <?php if ($user) { ?>
                    <?php if ($user['role'] === 'admin') { ?>
                        <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin</a></li>
                    <?php } else { ?>
                        <li class="nav-item"><a class="nav-link" href="user/user_dashboard.php">Dashboard</a></li>
                    <?php } ?>
                    <li class="nav-item"><a class="nav-link" href="user/user_posts.php">My Posts</a></li>
                    <li class="nav-item"><a class="nav-link" href="user/user_claims.php">My Claims</a></li>
                    <li class="nav-item"><a class="nav-link" href="user/user_item_claims.php">Claims on My Items</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="registration/logout.php">Logout</a></li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="registration/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="registration/register.php">Register</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h3 mb-3">Welcome to Lost &amp; Found</h1>
                    <p class="text-muted">Users can post lost or found items, others can claim them, and admin review. Posters have final say on approved claims.</p>
                    <div class="d-flex gap-2">
                        <a href="posts.php" class="btn btn-success">Browse Posts</a>
                        <?php if ($user) { ?>
                            <?php if ($user['role'] !== 'admin') { ?><a href="user/user_add_post.php" class="btn btn-outline-success">Add Post</a><?php } ?>
                        <?php } else { ?>
                            <a href="registration/login.php" class="btn btn-outline-success">Login</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>