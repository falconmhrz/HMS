<?php
// client_nav.php
if (!isset($_SESSION)) {
    session_start();
}
?>

<nav class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">

    <!-- Logo -->
    <a href="client_dashboard.php" class="flex items-center space-x-2">
      <img src="img/logo.png" alt="Legendary Hospital Logo" class="h-10 w-10 rounded-full">
      <span class="text-xl font-extrabold">Legendary Hospital</span>
    </a>

    <!-- Links -->
    <ul class="hidden md:flex space-x-6 font-medium items-center">
      <li>
        <a href="client_dashboard.php"
           class="hover:text-gray-900">
           Dashboard
        </a>
      </li>

      <li>
        <a href="client_home.php"
           class="hover:text-gray-900">
           Home
        </a>
      </li>

      <li>
        <a href="client_doc.php"
           class="hover:text-gray-900">
           Doctors
        </a>
      </li>

      <li>
        <a href="appointment.php"
           class="hover:text-gray-900">
           Appointments
        </a>
      </li>

      <li>
        <a href="client-dashboard.php"
           class="hover:text-gray-900">
           Profile
        </a>
      </li>

      <li>
        <span class="text-sm text-gray-600 mr-2">
          <?= htmlspecialchars($_SESSION['user']['fullname']) ?>
        </span>
      </li>

      <li>
        <a href="logout.php"
           class="text-red-600 font-semibold hover:text-red-800">
           Logout
        </a>
      </li>
    </ul>

  </div>
</nav>
