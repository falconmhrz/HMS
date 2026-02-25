<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $patients = $conn->query("
        SELECT u.id, u.fullname, u.email, u.phone, COUNT(a.id) AS total_appointments
        FROM users u
        LEFT JOIN appointments a ON u.id = a.user_id
        WHERE u.role='client' AND (fullname LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')
        GROUP BY u.id
        ORDER BY u.fullname
    ");
} else {
    $patients = $conn->query("
        SELECT u.id, u.fullname, u.email, u.phone, COUNT(a.id) AS total_appointments
        FROM users u
        LEFT JOIN appointments a ON u.id = a.user_id
        WHERE u.role='client'
        GROUP BY u.id
        ORDER BY u.fullname
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin - Patients</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen">

<!-- SIDEBAR -->
<div class="w-64 bg-gray-900 text-gray-200 p-6">
    <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>
    <nav class="space-y-3 text-sm">
        <a href="admin_dashboard.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Dashboard</a>
        <a href="admin_doctors.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Doctors</a>
        <a href="admin_clients.php" class="block px-3 py-2 bg-gray-800 rounded">Patients</a>
        <a href="admin_appointments.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Appointments</a>
        <a href="admin_logout.php" class="block px-3 py-2 text-red-400 hover:bg-gray-800 rounded">Logout</a>
    </nav>
</div>

<!-- MAIN -->
<div class="flex-1 p-10">
    <h1 class="text-2xl font-semibold mb-6">Registered Patients</h1>

    <!-- SEARCH -->
    <form method="GET" class="mb-6 flex">
        <input type="text" name="search" placeholder="Search by name, email, or phone"
            value="<?= htmlspecialchars($search) ?>"
            class="border px-3 py-2 rounded-l w-64 text-sm">
        <button type="submit" class="bg-gray-900 text-white px-4 rounded-r text-sm">
            Search
        </button>
    </form>

    <!-- PATIENT TABLE -->
    <div class="bg-white p-6 shadow rounded overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 border-b">
                <tr class="text-left">
                    <th class="px-4 py-2">Patient Name</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Phone</th>
                    <th class="px-4 py-2">Appointments</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($patients->num_rows === 0): ?>
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                            No patients found
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while($row = $patients->fetch_assoc()): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2"><?= htmlspecialchars($row['fullname']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($row['phone']) ?></td>
                            <td class="px-4 py-2 font-semibold"><?= $row['total_appointments'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>