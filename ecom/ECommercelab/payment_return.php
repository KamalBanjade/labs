<?php
session_start();
include('./includes/connect.php');

// Get params from Khalti
$pidx = $_GET['pidx'] ?? '';
$status = $_GET['status'] ?? '';
$transaction_id = $_GET['transaction_id'] ?? '';
$purchase_order_id = $_GET['purchase_order_id'] ?? '';

// Basic validation
if ($status === 'Completed') {
    // Success: Update order status in DB
    // e.g., UPDATE orders SET status='paid', transaction_id=$transaction_id WHERE pidx='$pidx' AND user_id={$_SESSION['user_id']}
    // Clear cart
    unset($_SESSION['cart']);
    echo "<div class='container mt-5'><div class='alert alert-success'>Payment Successful! Order ID: $purchase_order_id</div></div>";
} else {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Payment Failed or Cancelled.</div></div>";
}

// Optional: Verify with Khalti Lookup API (POST to /epayment/lookup/ with pidx and secret key)
?>
<!DOCTYPE html>
<html><head><title>Payment Status</title></head><body>
<a href="index.php" class="btn btn-primary">Back to Home</a>
</body></html>