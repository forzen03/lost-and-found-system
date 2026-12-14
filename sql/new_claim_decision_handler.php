
<?php

function handlePosterClaimDecision($conn, $claim_id, $decision, $user_id)
{
    // Allow only accepted or rejected decisions
    if (!in_array($decision, ['accepted', 'rejected'], true)) {
        die("Invalid decision.");
    }

    // Verify that the claim belongs to an item
    // posted by the logged-in user
    $verify_sql = "SELECT claims.id FROM claims
                   LEFT JOIN items ON claims.item_id = items.id
                   WHERE claims.id=$claim_id
                   AND items.user_id=$user_id";

    $verify_res = mysqli_query($conn, $verify_sql);

    if (!$verify_res || mysqli_num_rows($verify_res) == 0) {
        echo "Claim not found or access denied.";
        exit();
    }

    // Update the claim decision
    $update_sql = "UPDATE claims
                   SET poster_decision='$decision'
                   WHERE id=$claim_id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: ../user/user_item_claims.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
