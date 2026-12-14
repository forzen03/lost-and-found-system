<!-- <?php
// 4-) Program Modularisation: duplicated logic with poster_reject_claim.php

// Original Code:
// include "../config.php";
// if (!isset($_SESSION['user_id'])) {
//     header("Location: ../registration/login.php");
//     exit();
// }
// $claim_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
// $verify_sql = "SELECT claims.* FROM claims 
//               LEFT JOIN items ON claims.item_id = items.id 
//               WHERE claims.id=$claim_id AND items.user_id=" . (int)$_SESSION['user_id'];
// $verify_res = mysqli_query($conn, $verify_sql);
// if (!$verify_res || mysqli_num_rows($verify_res) == 0) {
//     echo "Claim not found or access denied.";
//     exit();
// }
// $update_sql = "UPDATE claims SET poster_decision='accepted' WHERE id=$claim_id";
// if (mysqli_query($conn, $update_sql)) {
//     header("Location: ../user/user_item_claims.php");
//     exit();
// } else {
//     echo "Error: " . mysqli_error($conn);
// }

// after create one center file do the logic(new_claim_decision_handler.php):
include "../config.php";
include_once "claim_decision_handler.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../registration/login.php");
    exit();
}

$claim_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

handlePosterClaimDecision(
    $conn,
    $claim_id,
    'accepted',
    (int) $_SESSION['user_id']
);
?>
