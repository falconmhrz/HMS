<?php
session_start();
include 'config.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION["user"];
$user_id = $user["id"];

/* FETCH USER APPOINTMENTS */
$result = mysqli_query($conn, "
    SELECT a.id, a.appointment_date, a.time_slot, a.reason, d.name 
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.user_id = '$user_id'
    ORDER BY a.appointment_date ASC
");

/* FETCH DOCTORS (DYNAMIC) */
$docRes = mysqli_query(
    $conn,
    "SELECT name, speciality FROM doctors ORDER BY name LIMIT 4"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Dashboard - Legendary Hospital</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<!-- NAVBAR -->
<nav class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">

    <a href="client_dashboard.php" class="flex items-center space-x-2">
      <img src="img/logo.png" class="h-10 w-10 rounded-full object-cover">
      <span class="font-extrabold text-xl">Legendary Hospital</span>
    </a>

    <div class="flex items-center space-x-4">
      <span class="text-sm text-gray-700">
        👋 <b><?= htmlspecialchars($user["fullname"]) ?></b>
      </span>
      <a href="logout.php" class="text-red-600 font-semibold hover:text-red-800">
        Logout
      </a>
    </div>

  </div>
</nav>

<!-- HERO -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-10">
  <div class="max-w-6xl mx-auto px-4">
    <h1 class="text-3xl font-bold mb-2">Welcome to Your Dashboard</h1>
    <p class="opacity-90">Manage appointments, explore doctors & stay healthy 🩺</p>
  </div>
</section>

<!-- QUICK ACTIONS -->
<section class="max-w-6xl mx-auto px-4 mt-8 grid md:grid-cols-3 gap-6">
  <a href="appointment.php" class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">
    <div class="text-3xl mb-2">📅</div>
    <h3 class="font-semibold">Book Appointment</h3>
    <p class="text-sm text-gray-600 mt-1">Schedule your next visit</p>
  </a>

  <a href="client_doc.php" class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">
    <div class="text-3xl mb-2">👨‍⚕️</div>
    <h3 class="font-semibold">Our Doctors</h3>
    <p class="text-sm text-gray-600 mt-1">Meet our specialists</p>
  </a>

  <a href="client_profile.php" class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center">
    <div class="text-3xl mb-2">👤</div>
    <h3 class="font-semibold">My Profile</h3>
    <p class="text-sm text-gray-600 mt-1">Update personal details</p>
  </a>
</section>

<!-- MAIN CONTENT -->
<section class="max-w-6xl mx-auto px-4 mt-10 grid md:grid-cols-2 gap-8">

  <!-- DOCTORS (DYNAMIC) -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-bold text-lg mb-4">👨‍⚕️ Available Doctors</h3>

    <?php if (mysqli_num_rows($docRes) == 0): ?>
      <p class="text-sm text-gray-500">No doctors available.</p>
    <?php else: ?>
      <ul class="space-y-2 text-sm">
        <?php while ($d = mysqli_fetch_assoc($docRes)): ?>
          <li>
            🩺 <?= htmlspecialchars($d['name']) ?> — <?= htmlspecialchars($d['speciality']) ?>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php endif; ?>

    <a href="client_doc.php" class="inline-block mt-4 text-green-600 font-semibold hover:underline">
      View All Doctors →
    </a>
  </div>

  <!-- APPOINTMENTS -->
  <div class="bg-white p-6 rounded-xl shadow">
    <h3 class="font-bold text-lg mb-4">📌 My Appointments</h3>

    <?php if (mysqli_num_rows($result) == 0): ?>
      <p class="text-gray-500 text-sm">No appointments booked yet.</p>
    <?php else: ?>
      <div class="space-y-4">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <div class="border rounded-lg p-4 flex justify-between items-start">
            <div>
              <h4 class="font-semibold"><?= htmlspecialchars($row["name"]) ?></h4>
              <p class="text-sm text-gray-600">
                📅 <?= $row["appointment_date"] ?> | ⏰ <?= $row["time_slot"] ?>
              </p>
              <p class="text-xs text-gray-500 mt-1">
                <?= htmlspecialchars($row["reason"]) ?>
              </p>
            </div>
            <a href="cancel_appointment.php?id=<?= $row['id'] ?>"
               onclick="return confirm('Cancel this appointment?')"
               class="text-red-600 text-sm font-semibold hover:text-red-800">
              Cancel
            </a>
          </div>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>

    <div class="mt-4 flex gap-4">
      <a href="client_appointment.php" class="text-green-600 font-semibold hover:underline">View Appointment</a>
    </div>
  </div>

</section>

<!-- FOOTER -->
<footer class="mt-12 bg-gray-800 text-white text-center py-4 text-sm">
  © 2025 Legendary Hospital. Stay Healthy 💙
</footer>

</body>
</html>
