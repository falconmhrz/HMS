<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

$aid = intval($_GET['aid'] ?? 0);
$user_id = $_SESSION['user']['id'];

$q = mysqli_query($conn, "
    SELECT a.id, d.name AS doctor
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    WHERE a.id=$aid AND a.user_id=$user_id
");

$appointment = mysqli_fetch_assoc($q);
if (!$appointment) {
    die("Invalid appointment");
}

$amount = 500;
?>
<!DOCTYPE html>
<html>
<head>
  <title>eSewa Payment</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-6 rounded shadow w-96 text-center">
  <h2 class="text-lg font-bold mb-3">eSewa Payment</h2>

  <p class="text-sm mb-2">Doctor: <?=htmlspecialchars($appointment['doctor'])?></p>
  <p class="font-semibold mb-4">Amount: Rs. <?=$amount?></p>

  <form method="GET" action="payment_esewa.php">

    <input type="hidden" name="aid" value="<?=$aid?>">
    <input type="hidden" name="amount" value="<?=$amount?>">
    <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
      Pay with eSewa
    </button>
  </form>

  <a href="client_appointments.php" class="block mt-4 text-sm text-gray-500">Cancel</a>
</div>

</body>
</html>
