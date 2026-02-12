<?php
include "../config.php";

if (isset($_POST['create'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    $user_id = (int) $_SESSION['user_id'];
    $image_name = "";
    
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $imageName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmpName, "../uploads/" . $imageName);
        $image_name = $imageName;
    }
    
    if ($image_name != "") {
        $ins_sql = "INSERT INTO items (title, description, type, location, image, status, user_id) VALUES ('$title', '$description', '$type', '$location', '$image_name', 'pending', $user_id)";
    } else {
        $ins_sql = "INSERT INTO items (title, description, type, location, status, user_id) VALUES ('$title', '$description', '$type', '$location', 'pending', $user_id)";
    }
    
    $ins_res = mysqli_query($conn, $ins_sql);
    if ($ins_res) {
        header("Location: ../user/user_posts.php");
        exit();
    }
}
?>