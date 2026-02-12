<?php
include "../config.php";

if (isset($_POST['save'])) {
    $id = (int) $_GET['id'];
    $user_id = (int) $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    
    $set_image = "";
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmpName, "../uploads/" . $imageName);
        $_SESSION['image'] = $imageName;
        $set_image = ", image='$imageName'";
    }
    
    $upd_sql = "UPDATE items SET title='$title', description='$description', type='$type', location='$location'" . $set_image . " WHERE id=$id AND user_id=$user_id";
    $upd_res = mysqli_query($conn, $upd_sql);
    
    if ($upd_res) {
        header("Location: ../user/user_posts.php");
        exit();
    }
}
?>