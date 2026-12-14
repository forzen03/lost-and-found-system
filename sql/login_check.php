<?php
include "../config.php";
$error = "";
if (isset($_POST['login'])) {
    $username = "";
    if (isset($_POST['username'])) {
        $username = $_POST['username'];
    } else {
        $username = "";
    }
    $password = "";
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
    } else {
        $password = "";
    }
    // 1-) Source Code Translation: changing from old version to newer

    //Old Code (old version):
    // $sql = "SELECT * FROM users WHERE username='$username'";
    // $result = mysqli_query($conn, $sql);

    // if ($result && mysqli_num_rows($result) > 0) {
    //     $row = mysqli_fetch_assoc($result);
    //     if ($password === $row['password']) {
    //         $_SESSION['user_id'] = $row['id'];
    //         $_SESSION['username'] = $row['username'];
    //         $_SESSION['role'] = $row['role'];
    //         $_SESSION['image'] = $row['profile_image'];
    //         if ($row['role'] == "admin") {
    //             header("Location: ../admin/dashboard.php");
    //             exit();
    //         } else {
    //             header("Location: ../user/user_dashboard.php");
    //             exit();
    //         }
    //     } else {
    //         $error = "Incorrect password.";
    //     }
    // } else {
    //     $error = "User not found.";
    // }
    //Improved Code: to prevent SQL Injection (newer PHP Version)
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");

    mysqli_stmt_bind_param($stmt, "s", $username);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['image'] = $row['profile_image'];

            if ($row['role'] == "admin") {
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                header("Location: ../user/user_dashboard.php");
                exit();
            }
        }   
        else {
            $error = "Incorrect password.";
        }
    } else {
    $error = "User not found.";
    }
    mysqli_stmt_close($stmt);
    }
else {
    $error = "Invalid request.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h2>Login Error</h2>
        <p><?php echo htmlspecialchars($error); ?></p>
        <p><a href="../registration/login.php">Back to Login</a></p>
    </div>
</body>
</html>