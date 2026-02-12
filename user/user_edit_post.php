<?php
include "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../registration/login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$user_sql = "SELECT * FROM users WHERE id=$user_id";
$user_res = mysqli_query($conn, $user_sql);
$user = null;
if ($user_res && mysqli_num_rows($user_res) > 0) {
    $user = mysqli_fetch_assoc($user_res);
} else {
    echo "User not found.";
    exit();
}

$post_sql = "SELECT * FROM items WHERE id=$id AND user_id=$user_id";
$post_res = mysqli_query($conn, $post_sql);
$post = null;
if ($post_res && mysqli_num_rows($post_res) > 0) {
    $post = mysqli_fetch_assoc($post_res);
} else {
    echo "Post not found or access denied.";
    exit();
}

$updated = false;
$error = "";

if (isset($_POST['save'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $location = $_POST['location'];

    if ($title == "" || $description == "" || ($type != "lost" && $type != "found") || $location == "") {
        $error = "Please fill all fields correctly.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    <div>
        <span>Lost & Found</span>
        <img src="../uploads/<?php if (isset($_SESSION['image']) && $_SESSION['image'] != '') { echo htmlspecialchars($_SESSION['image']); } else { echo 'default.jpg'; } ?>" width="40">
        <span>Hello, <?php echo htmlspecialchars($user['name']); ?></span>
        <span>Role: <?php echo htmlspecialchars($user['role']); ?></span>
        <span><a href="user_dashboard.php">Dashboard</a></span>
        <span><a href="user_profile.php">Profile</a></span>
        <span><a href="user_posts.php">My Posts</a></span>
        <span><a href="user_add_post.php">Add Post</a></span>
        <span><a href="user_claims.php">My Claims</a></span>
        <span><a href="user_item_claims.php">Claims on My Items</a></span>
        <span><a href="../posts.php">All Posts</a></span>
        <?php if ($user['role'] == 'admin') { ?>
            <span><a href="../admin/dashboard.php">Admin</a></span>
        <?php } ?>
        <span><a href="../registration/logout.php">Logout</a></span>
    </div>
    <h2>Edit Post</h2>
    <?php if ($updated) { echo "<p>Post updated.</p>"; } ?>
    <?php if ($error != "") { echo "<p>" . htmlspecialchars($error) . "</p>"; } ?>

    <form method="post" action="../sql/edit_post.php?id=<?php echo (int)$post['id']; ?>" enctype="multipart/form-data">
        <p>Title: <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required></p>
        <p>Description: <textarea name="description" required><?php echo htmlspecialchars($post['description']); ?></textarea></p>
        <p>Type: 
            <select name="type">
                <option value="lost" <?php if ($post['type']=='lost') { echo 'selected'; } ?>>lost</option>
                <option value="found" <?php if ($post['type']=='found') { echo 'selected'; } ?>>found</option>
            </select>
        </p>
        <p>Location:
            <select name="location">
                <option value="none" <?php if ($post['location']=='none') { echo 'selected'; } ?>>none</option>
                <option value="Department" <?php if ($post['location']=='Department') { echo 'selected'; } ?>>Department</option>
                <option value="Gym" <?php if ($post['location']=='Gym') { echo 'selected'; } ?>>Gym</option>
                <option value="library" <?php if ($post['location']=='library') { echo 'selected'; } ?>>library</option>
                <option value="parking" <?php if ($post['location']=='parking') { echo 'selected'; } ?>>parking</option>
            </select>
        </p>
        <?php if ($post['image'] != null && $post['image'] != "") { ?>
            <p>Current Image: <img src="../uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="image"></p>
        <?php } ?>
        <p>New Image: <input type="file" name="image"></p>
        <p><input type="submit" name="save" value="Save"></p>
    </form>
</body>
</html>