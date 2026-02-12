<?php
include "../config.php";

$id = (int) $_GET['id'];
$status = $_GET['status'];

if ($status == 'open' || $status == 'closed') {
    $upd_sql = "UPDATE items SET status='$status' WHERE id=$id";
    mysqli_query($conn, $upd_sql);
}

header("Location: ../admin/posts.php");
exit();
?>