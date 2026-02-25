<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM appointments WHERE id=$id");
    header("Location: admin_appointments.php");
    exit;
}

$sql = "
SELECT 
    a.id,
    a.appointment_date,
    a.time_slot,
    u.fullname AS patient_name,
    u.email AS patient_email,
    d.name AS doctor_name,
    d.speciality,
    p.status AS payment_status
FROM appointments a
JOIN users u ON a.user_id = u.id
JOIN doctors d ON a.doctor_id = d.id
LEFT JOIN payments p ON a.id = p.appointment_id
ORDER BY a.appointment_date DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Appointments</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- Sidebar -->
<div class="w-64 bg-gray-900 text-gray-200 p-6">
    <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>
    <nav class="space-y-3 text-sm">
        <a href="admin_dashboard.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Dashboard</a>
        <a href="admin_doctors.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Doctors</a>
        <a href="admin_clients.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Patients</a>
        <a href="admin_appointments.php" class="block px-3 py-2 bg-gray-800 rounded">Appointments</a>
        <a href="admin_logout.php" class="block px-3 py-2 text-red-400 hover:bg-gray-800 rounded">Logout</a>
    </nav>
</div>

<div class="flex-1 p-10">

<h1 class="text-2xl font-semibold mb-6">Appointments</h1>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="min-w-full text-sm">
<thead class="bg-gray-50 border-b">
<tr class="text-left">
<th class="px-4 py-3">Patient</th>
<th class="px-4 py-3">Doctor</th>
<th class="px-4 py-3">Date</th>
<th class="px-4 py-3">Time</th>
<th class="px-4 py-3">Payment</th>
<th class="px-4 py-3">Action</th>
</tr>
</thead>

<tbody>
<?php if (mysqli_num_rows($result) === 0): ?>
<tr>
<td colspan="6" class="px-4 py-4 text-center text-gray-500">
No appointments found
</td>
</tr>
<?php else: ?>
<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr class="border-b hover:bg-gray-50">

<td class="px-4 py-3">
<?=htmlspecialchars($row['patient_name'])?><br>
<span class="text-xs text-gray-500"><?=htmlspecialchars($row['patient_email'])?></span>
</td>

<td class="px-4 py-3">
<?=htmlspecialchars($row['doctor_name'])?><br>
<span class="text-xs text-gray-500"><?=htmlspecialchars($row['speciality'])?></span>
</td>

<td class="px-4 py-3"><?=htmlspecialchars($row['appointment_date'])?></td>
<td class="px-4 py-3"><?=htmlspecialchars($row['time_slot'])?></td>

<td class="px-4 py-3">
<?php
$status = strtolower($row['payment_status'] ?? 'pending');
if ($status === 'paid') {
    echo '<span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">Paid</span>';
} else {
    echo '<span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded">Pending</span>';
}
?>
</td>

<td class="px-4 py-3">
<a href="?delete=<?=$row['id']?>"
onclick="return confirm('Cancel this appointment?')"
class="text-red-600 text-xs hover:underline">
Cancel
</a>
</td>

</tr>
<?php endwhile; ?>
<?php endif; ?>
</tbody>
</table>
</div>

</div>
</div>

</body>
</html>