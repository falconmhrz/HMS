<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home - Legendary Hospital</title>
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
      <li><a href="client_dashboard.php" class="hover:text-gray-900">Dashboard</a></li>
      <li><a href="client_home.php" class="border-b-2 border-gray-900 pb-1 font-bold">Home</a></li>
      <li><a href="client_doc.php" class="hover:text-gray-900">Doctors</a></li>
      <li><a href="appointment.php" class="hover:text-gray-900">Appointments</a></li>
      <li><a href="client-dashboard.php" class="hover:text-gray-900">Profile</a></li>
      <li><a href="logout.php" class="text-red-600 font-semibold">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- ================= HERO ================= -->
<section class="relative h-[85vh] flex items-center justify-center text-white">
  <div class="absolute inset-0 bg-[url('https://source.unsplash.com/MNtag_eXMKw')] bg-cover bg-center"></div>
  <div class="absolute inset-0 bg-black/60"></div>

  <div class="relative z-10 max-w-3xl text-center px-6">
    <h1 class="text-5xl md:text-6xl font-extrabold mb-6">
      Your Health, Our Priority
    </h1>
    <p class="text-lg text-gray-200 mb-10">
      Trusted healthcare services with expert doctors, advanced facilities, and compassionate care.
    </p>

    <div class="flex justify-center gap-4">
      <a href="appointment.php"
         class="bg-white text-gray-900 px-7 py-3 rounded-lg font-semibold shadow hover:scale-105 transition">
        Book Appointment
      </a>
      <a href="client_doc.php"
         class="border border-white px-7 py-3 rounded-lg font-semibold hover:bg-white hover:text-gray-900 transition">
        View Doctors
      </a>
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="max-w-7xl mx-auto py-20 px-6 text-center">
  <h2 class="text-3xl font-bold mb-6">About Legendary Hospital</h2>
  <p class="max-w-4xl mx-auto text-gray-600 leading-relaxed">
    Legendary Hospital is a leading healthcare institution in Nepal, committed to delivering
    high-quality medical services using modern technology and experienced professionals.
    Our goal is to provide reliable, affordable, and patient-centered care for every individual.
  </p>
</section>

<!-- ================= SERVICES ================= -->
<section class="bg-gray-50 py-20">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-12">Our Key Services</h2>

    <div class="grid md:grid-cols-3 gap-10">
      <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition text-center">
        <h3 class="font-semibold text-lg mb-3">General Checkups</h3>
        <p class="text-sm text-gray-600">
          Preventive health checkups and diagnostics to monitor your overall wellbeing.
        </p>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition text-center">
        <h3 class="font-semibold text-lg mb-3">Emergency & Surgery</h3>
        <p class="text-sm text-gray-600">
          24/7 emergency services and advanced surgical care by experienced specialists.
        </p>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition text-center">
        <h3 class="font-semibold text-lg mb-3">Pharmacy & Laboratory</h3>
        <p class="text-sm text-gray-600">
          Fully equipped pharmacy and diagnostic labs for accurate and timely results.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ================= NEW SECTION: WHY CHOOSE US ================= -->
<section class="max-w-7xl mx-auto py-20 px-6">
  <h2 class="text-3xl font-bold text-center mb-12">Why Choose Us?</h2>

  <div class="grid md:grid-cols-4 gap-8 text-center">
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="font-semibold mb-2">Expert Doctors</h3>
      <p class="text-sm text-gray-600">Highly qualified specialists across multiple departments.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="font-semibold mb-2">Modern Equipment</h3>
      <p class="text-sm text-gray-600">Advanced medical technology for accurate diagnosis.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="font-semibold mb-2">Patient Safety</h3>
      <p class="text-sm text-gray-600">Strict safety standards and hygiene protocols.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="font-semibold mb-2">24/7 Support</h3>
      <p class="text-sm text-gray-600">Emergency and assistance available anytime.</p>
    </div>
  </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="bg-gray-50 py-20">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold mb-12">What Our Patients Say</h2>

    <div class="grid md:grid-cols-3 gap-10">
      <div class="bg-white p-8 rounded-2xl shadow">
        <p class="italic text-gray-600">
          “Professional staff and excellent care. I felt safe and well-treated.”
        </p>
        <h4 class="font-semibold mt-4">— Anish Newar</h4>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow">
        <p class="italic text-gray-600">
          “Modern facilities and friendly doctors. Highly recommended!”
        </p>
        <h4 class="font-semibold mt-4">— Rupa Shrestha</h4>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow">
        <p class="italic text-gray-600">
          “Quick service and great experience overall.”
        </p>
        <h4 class="font-semibold mt-4">— Bikash Maharjan</h4>
      </div>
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
      <h3 class="text-white font-semibold mb-2">Contact</h3>
      <p class="text-sm">
        info@legendhospital.com<br>
        Emergency: 911<br>
        24/7 Support Available
      </p>
    </div>
  </div>

  <div class="text-center text-sm text-gray-500 mt-8">
    © 2025 Legendary Hospital. All rights reserved.
  </div>
</footer>

</body>
</html>
