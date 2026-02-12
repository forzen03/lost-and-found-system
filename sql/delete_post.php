<?php
include "../config.php";

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

$del_sql = "DELETE FROM items WHERE id=$id AND user_id=$user_id";
mysqli_query($conn, $del_sql);

header("Location: ../user/user_posts.php");
exit();
?>