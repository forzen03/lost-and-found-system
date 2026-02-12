<?php
include "../config.php";

$id = (int) $_GET['id'];

$del_sql = "DELETE FROM users WHERE id=$id";
mysqli_query($conn, $del_sql);
$del_posts_sql = "DELETE FROM items WHERE user_id=$id";
mysqli_query($conn, $del_posts_sql);

$del_claims_sql = "DELETE FROM claims WHERE user_id=$id";
mysqli_query($conn, $del_claims_sql);

header("Location: ../admin/users.php");
exit();
?>