<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// handle cancel (only unpaid)
if (isset($_GET['cancel'])) {
    $aid = intval($_GET['cancel']);

    // ensure appointment is unpaid before deleting
    $check = mysqli_query($conn, "
        SELECT p.status 
        FROM appointments a
        LEFT JOIN payments p ON p.appointment_id = a.id
        WHERE a.id = $aid AND a.user_id = $user_id
    ");
    $row = mysqli_fetch_assoc($check);

    if (!$row || $row['status'] !== 'paid') {
        mysqli_query($conn, "DELETE FROM appointments WHERE id=$aid AND user_id=$user_id");
    }

    header("Location: client_appointments.php");
    exit;
}

// fetch appointments + payment status
$result = mysqli_query($conn, "
    SELECT 
        a.id,
        a.appointment_date,
        a.time_slot,
        d.name AS doctor,
        IFNULL(p.status, 'unpaid') AS payment_status
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    LEFT JOIN payments p ON p.appointment_id = a.id
    WHERE a.user_id = $user_id
    ORDER BY a.appointment_date
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Appointments</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<?php include 'client_nav.php'; ?>

<div class="max-w-6xl mx-auto mt-10 bg-white p-6 shadow rounded">
  <h2 class="text-2xl font-bold mb-6">My Appointments</h2>

  <?php if (mysqli_num_rows($result) === 0): ?>
    <p class="text-gray-500">No appointments booked.</p>
  <?php else: ?>
    <table class="w-full text-sm">
      <thead>
        <tr class="border-b text-gray-700">
          <th class="text-left py-3">Doctor</th>
          <th class="text-left py-3">Date</th>
          <th class="text-left py-3">Time</th>
          <th class="text-left py-3">Payment</th>
          <th class="text-left py-3">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr class="border-b hover:bg-gray-50">
          <td class="py-3"><?= htmlspecialchars($row['doctor']) ?></td>
          <td class="py-3"><?= $row['appointment_date'] ?></td>
          <td class="py-3"><?= $row['time_slot'] ?></td>

          <!-- PAYMENT STATUS -->
          <td class="py-3">
            <?php if ($row['payment_status'] === 'paid'): ?>
              <span class="text-green-600 font-semibold">Paid</span>
            <?php else: ?>
              <span class="text-yellow-600 font-semibold">Unpaid</span>
            <?php endif; ?>
          </td>

          <!-- ACTIONS -->
          <td class="py-3 space-x-2">
            <?php if ($row['payment_status'] !== 'paid'): ?>
              <a href="payment.php?aid=<?= $row['id'] ?>"
                 class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                 Pay Now
              </a>

              <a href="?cancel=<?= $row['id'] ?>"
                 onclick="return confirm('Cancel this appointment?')"
                 class="text-red-600 text-xs hover:text-red-800">
                 Cancel
              </a>
            <?php else: ?>
              <span class="text-gray-400 text-xs">No action</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

</body>
</html>
