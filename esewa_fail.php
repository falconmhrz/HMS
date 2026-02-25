<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;

// Update payment status to failed
if ($pid > 0) {
    mysqli_query($conn, "UPDATE payments SET status='failed' WHERE id=$pid");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Failed - Legendary Hospital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

<!-- Navbar -->
<header class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
    <a href="client-dashboard.php" class="flex items-center space-x-2">
      <img src="img/logo.png" class="h-10 w-10 rounded-full">
      <span class="text-xl font-extrabold">Legendary Hospital</span>
    </a>
  </div>
</header>

<!-- Failure Card -->
<main class="flex-1 flex items-center justify-center px-4 py-12">

  <div class="bg-white shadow-2xl rounded-xl p-10 max-w-md w-full text-center border">

      <div class="text-red-600 text-6xl mb-4">✖</div>

      <h2 class="text-2xl font-bold text-red-700 mb-2">
          Payment Failed
      </h2>

      <p class="text-gray-600 mb-6">
          Your eSewa payment was not successful.<br>
          Please try again.
      </p>

      <div class="space-y-3">
          <a href="client-dashboard.php"
             class="block w-full bg-green-800 text-white py-2 rounded-md hover:bg-green-600 transition">
             Go to Dashboard
          </a>

          <a href="javascript:history.back()"
             class="block w-full bg-gray-300 text-gray-800 py-2 rounded-md hover:bg-gray-400 transition">
             Retry Payment
          </a>
      </div>

  </div>

</main>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-4 text-center text-sm">
  © 2025 Legendary Hospital. All rights reserved.
</footer>

</body>
</html>