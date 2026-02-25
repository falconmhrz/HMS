<?php
session_start();
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $pass  = $_POST["password"];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($pass, $user["password"])) {

        // store user session
        $_SESSION["user"] = $user;

        // role-based redirect
        if ($user["role"] === "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: client-dashboard.php");
        }
        exit;

    } else {
        $message = "Invalid email or password";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - Legendary Hospital</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">

  <!-- Navbar -->
  <header class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
      <a href="dashborad.html" class="flex items-center space-x-2">
        <img src="img/logo.png" alt="Legendary Hospital Logo" class="h-10 w-10 rounded-full">
        <span class="text-xl font-extrabold">Legendary Hospital</span>
      </a>
      <ul class="hidden md:flex space-x-6 font-medium">
        <li><a href="login.php" class="hover:text-gray-900">Dashboard</a></li>
        <li><a href="login.php" class="hover:text-gray-900">Home</a></li>
        <li><a href="login.php" class="hover:text-gray-900">Doctors</a></li>
        <li><a href="login.php" class="hover:text-gray-900">Appointments</a></li>
        <li><a href="login.php" class="text-gray-900 border-b-2 font-bold border-gray-900">Login</a></li>
      </ul>
    </div>
  </header>

  <!-- Main: centers the login card -->
  <main class="flex-1 flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
      <div class="bg-white shadow rounded-lg p-8">
        <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

        <?php if($message) echo "<p class='text-red-600 text-center mb-4'>$message</p>"; ?>

        <form method="POST" class="space-y-4">

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" required
                   class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div class="flex items-center justify-between text-sm">
            <label class="flex items-center text-gray-600">
              <input type="checkbox" name="remember" class="mr-2"> Remember me
            </label>
            <a href="forgot.html" class="text-green-700 hover:underline">Forgot password?</a>
          </div>

          <button type="submit" class="w-full bg-green-800 text-white py-2 rounded-md hover:bg-green-600 transition">
            Login
          </button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-6">
          Don't have an account?
          <a href="register.php" class="text-blue-600 hover:underline">Register here</a>
        </p>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-8">
    <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
      <div>
        <h3 class="font-semibold text-lg mb-2">Legendary Hospital</h3>
        <p class="text-sm text-gray-300">
          123 Medical Street<br>
          Lalitpur, Nepal<br>
          Phone: +977-555-12345
        </p>
      </div>

      <div>
        <h3 class="font-semibold text-lg mb-2">Quick Links</h3>
        <ul class="space-y-1 text-sm">
          <li><a href="home.html" class="hover:underline">Home</a></li>
          <li><a href="doc.html" class="hover:underline">Doctors</a></li>
          <li><a href="appoint.html" class="hover:underline">Appointments</a></li>
          <li><a href="login.php" class="hover:underline">Login</a></li>
        </ul>
      </div>

      <div>
        <h3 class="font-semibold text-lg mb-2">Contact</h3>
        <ul class="text-sm text-gray-300 space-y-1">
          <li>Email: info@legendhospital.com</li>
          <li>Emergency: 911</li>
          <li>24/7 Support Available</li>
        </ul>
      </div>
    </div>

    <div class="border-t border-gray-700 mt-6 pt-4 text-center text-sm text-gray-400">
      © 2025 Legendary Hospital. All rights reserved.
    </div>
  </footer>

</body>
</html>
