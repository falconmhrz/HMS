<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$aid = intval($_GET['aid']);
$amount = 500.00;

$product_code = "EPAYTEST";
$secret = "8gBm/:&EnhH.1/q";

$transaction_uuid = uniqid("APT-");

// Prevent duplicate pending payments
$check = mysqli_query($conn,
"SELECT transaction_uuid FROM payments 
 WHERE appointment_id=$aid AND status='pending'");

if (mysqli_num_rows($check) > 0) {
    $row = mysqli_fetch_assoc($check);
    $transaction_uuid = $row['transaction_uuid'];
} else {
    mysqli_query($conn, "
    INSERT INTO payments 
    (user_id, appointment_id, amount, status, payment_method, transaction_uuid)
    VALUES ($user_id, $aid, $amount, 'pending', 'eSewa', '$transaction_uuid')
    ");
}

// Signature must match signed_field_names
$signedData = "total_amount=$amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
$signature = base64_encode(hash_hmac('sha256', $signedData, $secret, true));
?>

<!DOCTYPE html>
<html>
<body onload="document.forms[0].submit()">

<form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
  <input type="hidden" name="amount" value="<?=$amount?>">
  <input type="hidden" name="tax_amount" value="0">
  <input type="hidden" name="total_amount" value="<?=$amount?>">
  <input type="hidden" name="transaction_uuid" value="<?=$transaction_uuid?>">
  <input type="hidden" name="product_code" value="<?=$product_code?>">
  <input type="hidden" name="product_service_charge" value="0">
  <input type="hidden" name="product_delivery_charge" value="0">
  <input type="hidden" name="success_url" value="http://localhost/realbackend/esewa_success.php">
  <input type="hidden" name="failure_url" value="http://localhost/realbackend/esewa_fail.php">
  <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
  <input type="hidden" name="signature" value="<?=$signature?>">
</form>

<p>Redirecting to eSewa...</p>

</body>
</html>