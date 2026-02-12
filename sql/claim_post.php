<?php
include "../config.php";

if (isset($_POST['claim_item'])) {
    $item_id = (int) $_POST['item_id'];
    $user_id = (int) $_SESSION['user_id'];
    $msg = isset($_POST['message']) ? $_POST['message'] : "";
    
    $owner_sql = "SELECT user_id FROM items WHERE id=$item_id";
    $owner_res = mysqli_query($conn, $owner_sql);
    if ($owner_res && mysqli_num_rows($owner_res) > 0) {
        $owner_row = mysqli_fetch_assoc($owner_res);
        if ($owner_row['user_id'] == $user_id) {
            header("Location: ../posts.php?error=own_post");
            exit();
        }
    }
    
    $dup_sql = "SELECT id FROM claims WHERE item_id=$item_id AND user_id=$user_id";
    $dup_res = mysqli_query($conn, $dup_sql);
    if ($dup_res && mysqli_num_rows($dup_res) > 0) {
        header("Location: ../posts.php?error=duplicate");
        exit();
    }
    
    $ins_sql = "INSERT INTO claims (item_id, user_id, message, status) VALUES ($item_id, $user_id, '$msg', 'pending')";
    $ins_res = mysqli_query($conn, $ins_sql);
    
    if ($ins_res) {
        header("Location: ../posts.php?success=claimed");
        exit();
    }
}
?>