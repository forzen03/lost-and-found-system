<?php
include "../config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../registration/login.php");
    exit();
}

header("Location: ../sql/delete_post.php?id=" . $_GET['id']);
exit();