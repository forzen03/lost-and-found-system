<?php
include "../config.php";

$id = (int) $_GET['id'];

$del_claims_sql = "DELETE FROM claims WHERE item_id=$id";
mysqli_query($conn, $del_claims_sql);
$del_sql = "DELETE FROM items WHERE id=$id";
mysqli_query($conn, $del_sql);

header("Location: ../admin/posts.php");
exit();
?>