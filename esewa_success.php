<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_GET['data'])) {
    die("Invalid response from eSewa");
}

$data = json_decode(base64_decode($_GET['data']), true);

$secret = "8gBm/:&EnhH.1/q";

/* Build verification string */
$signedFields = explode(",", $data['signed_field_names']);
$verifyParts = [];

foreach ($signedFields as $field) {
    $verifyParts[] = $field . "=" . $data[$field];
}

$verifyString = implode(",", $verifyParts);

$generatedSignature = base64_encode(
    hash_hmac('sha256', $verifyString, $secret, true)
);

if ($generatedSignature !== $data['signature'] || $data['status'] !== "COMPLETE") {
    die("Payment verification failed.");
}

/* Update payment */
mysqli_query($conn, "
UPDATE payments 
SET status='paid', ref_id='{$data['transaction_code']}'
WHERE transaction_uuid='{$data['transaction_uuid']}'
");

/* Fetch receipt details */
$result = mysqli_query($conn, "
SELECT 
    p.amount,
    a.appointment_date,
    a.time_slot,
    d.name AS doctor
FROM payments p
JOIN appointments a ON a.id = p.appointment_id
JOIN doctors d ON d.id = a.doctor_id
WHERE p.transaction_uuid='{$data['transaction_uuid']}'
LIMIT 1
");

$receipt = mysqli_fetch_assoc($result);

if (!$receipt) {
    die("Payment successful but receipt not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded shadow-lg w-96 text-center">

    <h2 class="text-2xl font-bold text-green-600 mb-4">
        Payment Successful
    </h2>

    <div class="text-left text-sm space-y-2">
        <p><strong>Doctor:</strong> <?= htmlspecialchars($receipt['doctor']) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($receipt['appointment_date']) ?></p>
        <p><strong>Time:</strong> <?= htmlspecialchars($receipt['time_slot']) ?></p>
        <p><strong>Amount:</strong> Rs. <?= htmlspecialchars($receipt['amount']) ?></p>
        <p><strong>Transaction ID:</strong> <?= htmlspecialchars($data['transaction_code']) ?></p>
    </div>

    <a href="client_appointment.php"
       class="block mt-6 bg-green-600 text-white py-2 rounded hover:bg-green-700">
       Go to My Appointments
    </a>

</div>

</body>
</html>