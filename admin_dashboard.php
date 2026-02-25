<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- Sidebar -->
<div class="w-64 bg-gray-900 text-gray-200 p-6">
    <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>

    <nav class="space-y-3 text-sm">
        <a href="admin_dashboard.php" class="block px-3 py-2 bg-gray-800 rounded">Dashboard</a>
        <a href="admin_doctors.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Doctors</a>
        <a href="admin_clients.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Patients</a>
        <a href="admin_appointments.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Appointments</a>
        <a href="admin_logout.php" class="block px-3 py-2 text-red-400 hover:bg-gray-800 rounded">Logout</a>
    </nav>
</div>

<!-- Main -->
<div class="flex-1 p-10">

    <h1 class="text-2xl font-semibold mb-8">Dashboard Overview</h1>

    <div class="grid md:grid-cols-3 gap-6">

        <a href="admin_doctors.php" class="bg-white p-6 rounded shadow hover:shadow-md">
            <h3 class="font-semibold mb-2">Manage Doctors</h3>
            <p class="text-gray-600 text-sm">Add and remove doctors</p>
        </a>

        <a href="admin_clients.php" class="bg-white p-6 rounded shadow hover:shadow-md">
            <h3 class="font-semibold mb-2">Registered Patients</h3>
            <p class="text-gray-600 text-sm">View patient list</p>
        </a>

        <a href="admin_appointments.php" class="bg-white p-6 rounded shadow hover:shadow-md">
            <h3 class="font-semibold mb-2">Appointments</h3>
            <p class="text-gray-600 text-sm">View all bookings</p>
        </a>

    </div>

</div>
</div>
</body>
</html>