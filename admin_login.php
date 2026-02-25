<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? AND role = 'admin'");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($res);
    

    if ($admin && password_verify($pass, $admin['password'])) {
        $_SESSION['admin'] = $admin;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid admin credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<div class="bg-white p-6 rounded shadow w-80">
  <h2 class="text-xl font-bold mb-4 text-center">Admin Login</h2>

  <?php if ($error): ?>
    <p class="text-red-600 text-sm text-center mb-3"><?=$error?></p>
  <?php endif; ?>

  <form method="POST" class="space-y-3">
    <input type="email" name="email" placeholder="Admin Email" required
           class="w-full border p-2 rounded">
    <input type="password" name="password" placeholder="Password" required
           class="w-full border p-2 rounded">
    <button class="w-full bg-blue-700 text-white py-2 rounded hover:bg-blue-800">
      Login
    </button>
  </form>
</div>

</body>
</html>
