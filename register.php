<?php
include 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['fullname'];
    $email = $_POST['email'];
    $pass1 = $_POST['password'];
    $pass2 = $_POST['confirm_password'];

    if ($pass1 !== $pass2) {
        $message = "Passwords do not match";
    } else {

        $pass = password_hash($pass1, PASSWORD_DEFAULT);

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {
            $message = "Email already exists";
        } else {
            mysqli_query($conn, "INSERT INTO users(fullname,email,password) VALUES('$name','$email','$pass')");
            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Legendary Hospital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

<!-- Navbar -->
<header class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
    <a href="dashborad.html" class="flex items-center space-x-2">
      <img src="img/logo.png" class="h-10 w-10 rounded-full">
      <span class="text-xl font-extrabold">Legendary Hospital</span>
    </a>
    <ul class="hidden md:flex space-x-6 font-medium">
      <li><a href="index.html" class="hover:text-gray-900">Home</a></li>
      <li><a href="doc.html" class="hover:text-gray-900">Doctors</a></li>
      <li><a href="appoint.html" class="hover:text-gray-900">Appointments</a></li>
      <li><a href="login.php" class="hover:text-gray-900">Login</a></li>
    </ul>
  </div>
</header>

<!-- Register Section -->
<main class="flex-1 flex items-center justify-center px-4 py-12">

  <div class="w-full max-w-lg">
    <div class="bg-white shadow-2xl rounded-xl p-10 border border-gray-200">

      <h2 class="text-3xl font-bold text-center text-green-800 mb-2">
        Create Account
      </h2>
      <p class="text-center text-gray-500 mb-6">
        Join Legendary Hospital Today
      </p>

      <?php if($message): ?>
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-center">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="space-y-5">

        <div>
          <label class="block text-sm font-medium text-gray-700">Full Name</label>
          <input type="text" name="fullname" required
            class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-green-600 focus:outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" required
            class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-green-600 focus:outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <input type="password" name="password" required
            class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-green-600 focus:outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
          <input type="password" name="confirm_password" required
            class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-green-600 focus:outline-none">
        </div>

        <button type="submit"
          class="w-full bg-green-800 text-white py-3 rounded-md hover:bg-green-600 transition font-semibold text-lg shadow-md">
          Register
        </button>

      </form>

      <p class="text-sm text-center text-gray-600 mt-6">
        Already have an account?
        <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
      </p>

    </div>
  </div>

</main>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-6 text-center text-sm">
  © 2025 Legendary Hospital. All rights reserved.
</footer>

</body>
</html>
