<?php
include "../config.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $profile_image = "";
    
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != "") {
        $imageName = $_FILES['profile_image']['name'];
        $tmpName = $_FILES['profile_image']['tmp_name'];
        move_uploaded_file($tmpName, "../uploads/" . $imageName);
        $profile_image = $imageName;
    }
    
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0)
        echo "Username already exists!";
    else {
        if ($profile_image != "") {
            $sql = "INSERT INTO users (username, name, email, password, role, profile_image) VALUES ('$username', '$name', '$email', '$password', 'user', '$profile_image')";
        } else {
            $sql = "INSERT INTO users (username, name, email, password, role) VALUES ('$username', '$name', '$email', '$password', 'user')";
        }
        if (mysqli_query($conn, $sql))
            header("Location: ../registration/login.php");
        else 
            echo "Registration failed!";
    }
}
?>