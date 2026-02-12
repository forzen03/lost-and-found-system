<?php
include "../config.php";

$id = (int) $_GET['id'];

$upd_sql = "UPDATE claims SET status='rejected' WHERE id=$id";
mysqli_query($conn, $upd_sql);

header("Location: ../admin/claims.php");
exit();
?>