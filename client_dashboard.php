<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Legendary Hospital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 flex justify-between items-center h-16">

    <a href="client_dashboard.php" class="flex items-center space-x-3">
      <img src="img/logo.png" class="h-10 w-10 rounded-full shadow">
      <span class="text-xl font-extrabold">Legendary Hospital</span>
    </a>

    <ul class="flex items-center space-x-6 font-medium">
      <li><a href="client_dashboard.php" class="border-b-2 border-gray-900 pb-1">Dashboard</a></li>
      <li><a href="client_home.php" class="hover:text-gray-900">Home</a></li>
      <li><a href="client_doc.php" class="hover:text-gray-900">Doctors</a></li>
      <li><a href="appointment.php" class="hover:text-gray-900">Appointments</a></li>
      <li><a href="client-dashboard.php" class="hover:text-gray-900">Profile</a></li>
      <li><a href="logout.php" class="text-red-600 font-semibold">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- ================= HERO ================= -->
<section class="relative h-[75vh] flex items-center justify-center">
  <div class="absolute inset-0 bg-[url('https://source.unsplash.com/W7cPAt0s9xI')] bg-cover bg-center"></div>
  <div class="absolute inset-0 bg-black/60"></div>

  <div class="relative z-10 text-center max-w-3xl px-6 text-white">
    <h1 class="text-5xl md:text-6xl font-extrabold">Patient Dashboard</h1>
    <p class="mt-6 text-lg text-gray-200">
      Welcome back, <span class="font-semibold"><?= htmlspecialchars($user['fullname']) ?></span><br>
      Your healthcare, simplified and secure.
    </p>

    <div class="mt-10 flex justify-center gap-4">
      <a href="appointment.php"
         class="bg-white text-gray-900 px-6 py-3 rounded-lg font-semibold shadow hover:scale-105 transition">
        Book Appointment
      </a>
      <a href="client_doc.php"
         class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-gray-900 transition">
        Find Doctor
      </a>
    </div>
  </div>
</section>

<!-- ================= QUICK STATS ================= -->
<section class="max-w-7xl mx-auto py-20 px-6">
  <h2 class="text-3xl font-bold text-center mb-12">Quick Overview</h2>

  <div class="grid md:grid-cols-3 gap-8">
    <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-xl transition">
      <h3 class="text-4xl font-extrabold">120+</h3>
      <p class="mt-3 text-gray-500">Appointments Today</p>
    </div>

    <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-xl transition">
      <h3 class="text-4xl font-extrabold">45</h3>
      <p class="mt-3 text-gray-500">Doctors Available</p>
    </div>

    <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-xl transition">
      <h3 class="text-4xl font-extrabold">30</h3>
      <p class="mt-3 text-gray-500">New Patients</p>
    </div>
  </div>
</section>

<!-- ================= NEW SECTION: HEALTH TIPS ================= -->
<section class="bg-white py-20">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-12">Health Tips & Notices</h2>

    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-lg mb-2">🫀 Heart Care</h3>
        <p class="text-sm text-gray-600">
          Maintain a balanced diet, exercise regularly, and schedule routine heart checkups.
        </p>
      </div>

      <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-lg mb-2">🧴 Skin Health</h3>
        <p class="text-sm text-gray-600">
          Stay hydrated and consult a dermatologist for persistent skin conditions.
        </p>
      </div>

      <div class="bg-gray-50 p-8 rounded-2xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-lg mb-2">📢 Hospital Notice</h3>
        <p class="text-sm text-gray-600">
          OPD services remain open from 9 AM – 6 PM, Sunday to Friday.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ================= DOCTORS ================= -->
<section class="bg-gray-50 py-20">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-12">Our Expert Doctors</h2>

    <div class="grid md:grid-cols-3 gap-10">
      <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-xl transition">
        <img src="img/angela.jpg" class="w-28 h-28 mx-auto rounded-full shadow mb-4">
        <h3 class="font-semibold text-lg">Dr. Salina Maharjan</h3>
        <p class="text-gray-500 text-sm">Cardiologist</p>
      </div>

      <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-xl transition">
        <img src="img/floryn.jpg" class="w-28 h-28 mx-auto rounded-full shadow mb-4">
        <h3 class="font-semibold text-lg">Dr. Mejju Chaudhary</h3>
        <p class="text-gray-500 text-sm">Dermatologist</p>
      </div>

      <div class="bg-white rounded-2xl shadow p-8 text-center hover:shadow-xl transition">
        <img src="img/carmila.jpg" class="w-28 h-28 mx-auto rounded-full shadow mb-4">
        <h3 class="font-semibold text-lg">Dr. Maya Lama</h3>
        <p class="text-gray-500 text-sm">Orthopedic</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= FEATURES ================= -->
<section class="max-w-7xl mx-auto py-20 px-6">
  <h2 class="text-3xl font-bold text-center mb-12">System Features</h2>

  <div class="grid md:grid-cols-3 gap-10">
    <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition">
      <h3 class="font-semibold text-lg mb-3">Appointment Management</h3>
      <p class="text-sm text-gray-600">
        Easily book, update, or cancel appointments anytime.
      </p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition">
      <h3 class="font-semibold text-lg mb-3">Patient Records</h3>
      <p class="text-sm text-gray-600">
        Securely access your medical records and history.
      </p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition">
      <h3 class="font-semibold text-lg mb-3">Billing Automation</h3>
      <p class="text-sm text-gray-600">
        Transparent billing and online payment tracking.
      </p>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-gray-900 text-gray-300 py-10">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">
    <div>
      <h3 class="text-white font-semibold mb-2">Legendary Hospital</h3>
      <p class="text-sm">
        Lalitpur, Nepal<br>
        Phone: +977-555-12345
      </p>
    </div>

    <div>
      <h3 class="text-white font-semibold mb-2">Quick Links</h3>
      <ul class="text-sm space-y-1">
        <li><a href="client_home.php" class="hover:underline">Home</a></li>
        <li><a href="client_doc.php" class="hover:underline">Doctors</a></li>
        <li><a href="appointment.php" class="hover:underline">Appointments</a></li>
        <li><a href="logout.php" class="text-red-500 font-semibold">Logout</a></li>
      </ul>
    </div>

    <div>
      <h3 class="text-white font-semibold mb-2">Support</h3>
      <p class="text-sm">
        24/7 Emergency Service<br>
        info@legendhospital.com
      </p>
    </div>
  </div>

  <div class="text-center text-sm text-gray-500 mt-8">
    © 2025 Legendary Hospital. All rights reserved.
  </div>
</footer>

</body>
</html>
