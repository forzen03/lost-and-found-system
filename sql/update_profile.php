<?php
include "../config.php";

if (isset($_POST['update_profile'])) {
    $user_id = (int) $_SESSION['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = isset($_POST['password']) ? $_POST['password'] : "";
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
        $imageName = $_FILES['profile_image']['name'];
        $tmpName = $_FILES['profile_image']['tmp_name'];
        move_uploaded_file($tmpName, "../uploads/" . $imageName);
        $_SESSION['image'] = $imageName;
        
        if ($password != "") {
            $upd_sql = "UPDATE users SET name='$name', email='$email', password='$password', profile_image='$imageName' WHERE id=$user_id";
        } else {
            $upd_sql = "UPDATE users SET name='$name', email='$email', profile_image='$imageName' WHERE id=$user_id";
        }
    } else {
        if ($password != "") {
            $upd_sql = "UPDATE users SET name='$name', email='$email', password='$password' WHERE id=$user_id";
        } else {
            $upd_sql = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";
        }
    }
    
    $upd_res = mysqli_query($conn, $upd_sql);
    if ($upd_res) {
        header("Location: ../user/user_profile.php");
        exit();
    }
}
?>