<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$appointment_id = intval($_GET['aid']);
$amount = 500.00; // fixed consultation fee

// prevent duplicate payment
$check = mysqli_query($conn,
    "SELECT * FROM payments 
     WHERE appointment_id=$appointment_id AND status='paid'"
);

if (mysqli_num_rows($check) > 0) {
    die("Already paid");
}

// insert pending payment
mysqli_query($conn,
    "INSERT INTO payments (appointment_id, user_id, amount, method, status)
     VALUES ($appointment_id, $user_id, $amount, 'eSewa', 'pending')"
);

$pid = mysqli_insert_id($conn);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Redirecting to eSewa</title>
</head>
<body onload="document.forms[0].submit()">

<form action="https://uat.esewa.com.np/epay/main" method="POST">
  <input type="hidden" name="amt" value="<?=$amount?>">
  <input type="hidden" name="tAmt" value="<?=$amount?>">
  <input type="hidden" name="pid" value="<?=$pid?>">
  <input type="hidden" name="scd" value="EPAYTEST">
  <input type="hidden" name="su" value="http://localhost/hospital/esewa_success.php">
  <input type="hidden" name="fu" value="http://localhost/hospital/esewa_fail.php">
</form>

<p>Redirecting to eSewa...</p>
</body>
</html>
