<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

/* FETCH DOCTORS FROM DATABASE */
$doctors = mysqli_query($conn, "SELECT id, name, speciality, image FROM doctors ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctors - Legendary Hospital</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- NAVBAR -->
<nav class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
    <a href="client_dashboard.php" class="flex items-center space-x-2">
      <img src="img/logo.png" class="h-10 w-10 rounded-full">
      <span class="text-xl font-extrabold">Legendary Hospital</span>
    </a>
    <ul class="hidden md:flex space-x-6 font-medium">
      <li><a href="client_dashboard.php">Dashboard</a></li>
      <li><a href="client_home.php">Home</a></li>
      <li><a class="border-b-2 border-gray-900 font-bold">Doctors</a></li>
      <li><a href="appointment.php">Appointments</a></li>
      <li><a href="client-dashboard.php">Profile</a></li>
      <li><a href="logout.php" class="text-red-600 font-semibold">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- HERO -->
<section class="bg-white py-12 shadow-sm">
  <div class="max-w-4xl mx-auto text-center px-4">
    <h1 class="text-4xl font-extrabold mb-3">Meet Our Expert Doctors</h1>
    <p class="text-gray-600">
      Trusted specialists ready to take care of your health.
    </p>
  </div>
</section>

<!-- DOCTOR GRID -->
<main class="py-12">
  <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-4">

    <?php if (mysqli_num_rows($doctors) == 0): ?>
      <p class="col-span-3 text-center text-gray-500">No doctors available.</p>
    <?php else: ?>
      <?php while ($d = mysqli_fetch_assoc($doctors)): ?>
        <?php
            $imgPath = (!empty($d['image']) && file_exists("img/" . $d['image'])) 
                        ? "img/" . $d['image'] 
                        : "img/default-doctor.png";
        ?>
        <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden group">
          <img src="<?= $imgPath ?>"
               class="w-full h-52 object-cover group-hover:scale-105 transition duration-300">

          <div class="p-5 text-center">
            <h3 class="font-bold text-lg"><?= htmlspecialchars($d['name']) ?></h3>
            <span class="inline-block mt-1 text-sm text-green-700 bg-green-100 px-3 py-1 rounded-full">
              <?= htmlspecialchars($d['speciality']) ?>
            </span>

            <!-- Redirects to appointment.php with doctor_id -->
            <a href="appointment.php?doctor_id=<?= $d['id'] ?>"
               class="block mt-4 bg-green-700 text-white py-2 rounded-lg hover:bg-green-800 transition">
               Book Appointment
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>

  </div>
</main>

<!-- FOOTER -->
<footer class="bg-gray-800 text-white py-6 text-center text-sm">
  © 2026 Legendary Hospital. All rights reserved.
</footer>

</body>
</html>