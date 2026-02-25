<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$success = "";
$error = "";

$mustComplete = isset($_GET['complete']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST['fullname']);
    $gender   = $_POST['gender'];
    $age      = intval($_POST['age']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);

    if ($fullname === "" || $gender === "" || $age === "" || $phone === "" || $address === "") {
        $error = "All fields are required.";
    }
    elseif (!preg_match("/^[a-zA-Z\s]+$/", $fullname)) {
        $error = "Name must contain only letters.";
    }
    elseif ($age < 1 || $age > 120) {
        $error = "Age must be between 1 and 120.";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone number must be exactly 10 digits.";
    }
    else {

        $stmt = mysqli_prepare($conn,
            "UPDATE users SET fullname=?, gender=?, age=?, phone=?, address=? WHERE id=?"
        );

        mysqli_stmt_bind_param($stmt, "ssissi",
            $fullname, $gender, $age, $phone, $address, $user['id']
        );

        if (mysqli_stmt_execute($stmt)) {

            $success = "Profile updated successfully.";

            $res = mysqli_query($conn, "SELECT * FROM users WHERE id=".$user['id']);
            $_SESSION['user'] = mysqli_fetch_assoc($res);
            $user = $_SESSION['user'];

        } else {
            $error = "Failed to update profile.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile - Legendary Hospital</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

<!-- NAVBAR -->
<nav class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
    <a href="client_dashboard.php" class="flex items-center space-x-2">
      <img src="img/logo.png" class="h-10 w-10 rounded-full">
      <span class="text-xl font-extrabold">Legendary Hospital</span>
    </a>

    <ul class="hidden md:flex space-x-6 font-medium">
      <li><a href="client_dashboard.php">Dashboard</a></li>
      <li><a href="client_home.php">Home</a></li>
      <li><a href="client_doc.php">Doctors</a></li>
      <li><a href="appointment.php">Appointments</a></li>
      <li><a class="border-b-2 border-emerald-600 font-bold text-emerald-700">Profile</a></li>
      <li><a href="logout.php" class="text-red-600">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- MAIN -->
<main class="flex-1 py-10 px-4">
<div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8">

<!-- EDIT FORM -->
<div class="bg-white shadow-lg rounded-xl p-8">
<h2 class="text-2xl font-bold mb-6 text-emerald-700">Edit Profile</h2>

<?php if ($error): ?>
<div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-3 rounded">
<?=$error?>
</div>
<?php endif; ?>

<?php if ($success): ?>
<div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 p-3 rounded">
<?=$success?>
</div>
<?php endif; ?>
<?php if ($mustComplete): ?>
<div class="mb-4 bg-yellow-50 border border-yellow-300 text-yellow-700 p-3 rounded">
⚠ Please complete your profile before booking an appointment.
</div>
<?php endif; ?>
<form method="POST" class="space-y-4">

<div>
<label class="text-sm font-medium">Full Name</label>
<input type="text" name="fullname"
value="<?=htmlspecialchars($user['fullname'] ?? '')?>"
pattern="[A-Za-z\s]+"
class="w-full mt-1 px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-500"
required>
</div>

<div>
<label class="text-sm font-medium">Email</label>
<input type="email"
value="<?=htmlspecialchars($user['email'] ?? '')?>"
disabled
class="w-full mt-1 px-3 py-2 border rounded-md bg-gray-100">
</div>

<div>
<label class="text-sm font-medium">Gender</label>
<select name="gender"
class="w-full mt-1 px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-500"
required>
<option value="">Select</option>
<option value="Male" <?=($user['gender'] ?? '')=="Male"?"selected":""?>>Male</option>
<option value="Female" <?=($user['gender'] ?? '')=="Female"?"selected":""?>>Female</option>
<option value="Other" <?=($user['gender'] ?? '')=="Other"?"selected":""?>>Other</option>
</select>
</div>

<div>
<label class="text-sm font-medium">Age</label>
<input type="number" name="age" min="1" max="120"
value="<?=htmlspecialchars($user['age'] ?? '')?>"
class="w-full mt-1 px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-500"
required>
</div>

<div>
<label class="text-sm font-medium">Phone</label>
<input type="text" name="phone"
maxlength="10"
pattern="[0-9]{10}"
value="<?=htmlspecialchars($user['phone'] ?? '')?>"
class="w-full mt-1 px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-500"
required>
</div>

<div>
<label class="text-sm font-medium">Address</label>
<textarea name="address" rows="3"
class="w-full mt-1 px-3 py-2 border rounded-md focus:ring-2 focus:ring-emerald-500"
required><?=htmlspecialchars($user['address'] ?? '')?></textarea>
</div>

<button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg font-semibold">
Save Changes
</button>

</form>
</div>

<!-- PROFILE SUMMARY -->
<div class="bg-white shadow-lg rounded-xl p-8">
<h2 class="text-2xl font-bold mb-6">Profile Summary</h2>

<div class="space-y-4 text-sm">

<div class="flex justify-between border-b pb-2">
<span class="font-medium text-gray-600">Full Name</span>
<span><?=htmlspecialchars($user['fullname'] ?? '')?></span>
</div>

<div class="flex justify-between border-b pb-2">
<span class="font-medium text-gray-600">Email</span>
<span><?=htmlspecialchars($user['email'] ?? '')?></span>
</div>

<div class="flex justify-between border-b pb-2">
<span class="font-medium text-gray-600">Gender</span>
<span><?=htmlspecialchars($user['gender'] ?? '')?></span>
</div>

<div class="flex justify-between border-b pb-2">
<span class="font-medium text-gray-600">Age</span>
<span><?=htmlspecialchars($user['age'] ?? '')?></span>
</div>

<div class="flex justify-between border-b pb-2">
<span class="font-medium text-gray-600">Phone</span>
<span><?=htmlspecialchars($user['phone'] ?? '')?></span>
</div>

<div class="flex justify-between">
<span class="font-medium text-gray-600">Address</span>
<span class="text-right"><?=htmlspecialchars($user['address'] ?? '')?></span>
</div>

</div>

<p class="mt-6 text-xs text-gray-500">
If anything looks incorrect, update your details from the form.
</p>

</div>

</div>
</main>

<footer class="bg-gray-800 text-white text-center py-4 text-sm">
© 2026 Legendary Hospital
</footer>

</body>
</html>