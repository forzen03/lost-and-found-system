<?php
include "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../registration/login.php");
    exit();
}

$admin_id = (int) $_SESSION['user_id'];
$admin_sql = "SELECT * FROM users WHERE id=$admin_id";
$admin_res = mysqli_query($conn, $admin_sql);
$admin = null;
if ($admin_res && mysqli_num_rows($admin_res) > 0) {
    $admin = mysqli_fetch_assoc($admin_res);
} else {
    echo "User not found.";
    exit();
}

if ($admin['role'] != 'admin') {
    echo "Access denied. Admin only.";
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$user_sql = "SELECT * FROM users WHERE id=$id";
$user_res = mysqli_query($conn, $user_sql);
$user = null;
if ($user_res && mysqli_num_rows($user_res) > 0) {
    $user = mysqli_fetch_assoc($user_res);
} else {
    echo "User not found.";
    exit();
}

$error = "";
$updated = false;

if (isset($_POST['update_user'])) {
    $username = $_POST['username'];
    $password = isset($_POST['password']) ? $_POST['password'] : "";

    if ($username == "") {
        $error = "Username is required";
    } else {
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
            $imageName = $_FILES['profile_image']['name'];
            $tmpName = $_FILES['profile_image']['tmp_name'];
            move_uploaded_file($tmpName, "../uploads/" . $imageName);
            
            if ($password != "") {
                $upd_sql = "UPDATE users SET username='$username', password='$password', profile_image='$imageName' WHERE id=$id";
            } else {
                $upd_sql = "UPDATE users SET username='$username', profile_image='$imageName' WHERE id=$id";
            }
        } else {
            if ($password != "") {
                $upd_sql = "UPDATE users SET username='$username', password='$password' WHERE id=$id";
            } else {
                $upd_sql = "UPDATE users SET username='$username' WHERE id=$id";
            }
        }
        $upd_res = mysqli_query($conn, $upd_sql);
        if ($upd_res) {
            $updated = true;
            $user_res = mysqli_query($conn, $user_sql);
            if ($user_res && mysqli_num_rows($user_res) > 0) {
                $user = mysqli_fetch_assoc($user_res);
            }
        } else {
            $error = "Update failed";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <div>
        <span>Lost & Found Admin</span>
        <img src="../uploads/<?php if (isset($_SESSION['image']) && $_SESSION['image'] != '') { echo htmlspecialchars($_SESSION['image']); } else { echo 'default.jpg'; } ?>" width="40">
        <span>Hello, <?php echo htmlspecialchars($admin['name']); ?></span>
        <span>Role: <?php echo htmlspecialchars($admin['role']); ?></span>
        <span><a href="dashboard.php">Dashboard</a></span>
        <span><a href="users.php">Manage Users</a></span>
        <span><a href="posts.php">Manage Posts</a></span>
        <span><a href="claims.php">Manage Claims</a></span>
        <span><a href="../registration/logout.php">Logout</a></span>
    </div>
    <h2>Edit User</h2>
    <?php if ($updated) { echo "<p>User updated.</p>"; } ?>
    <?php if ($error != "") { echo "<p>" . htmlspecialchars($error) . "</p>"; } ?>

    <div>
        <img src="../uploads/<?php if (isset($user['profile_image']) && $user['profile_image'] != '') { echo htmlspecialchars($user['profile_image']); } else { echo 'default.jpg'; } ?>" width="120">
    </div>

    <form method="post" action="edit_user.php?id=<?php echo (int)$user['id']; ?>" enctype="multipart/form-data">
        <p>Username: <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required></p>
        <p>Name: <?php echo htmlspecialchars($user['name']); ?></p>
        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
        <p>Role: <?php echo htmlspecialchars($user['role']); ?></p>
        <p>Profile Image: <input type="file" name="profile_image"></p>
        <p>Password (leave blank to keep current): <input type="password" name="password"></p>
        <p><input type="submit" name="update_user" value="Save"></p>
        <p><a href="users.php">Back to Users</a></p>
    </form>
</body>
</html>