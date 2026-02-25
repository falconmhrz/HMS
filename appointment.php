<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

// Check profile completion
if (empty($user['age']) || empty($user['phone']) || empty($user['address']) || empty($user['gender'])) {
    header("Location: client_profile.php?complete=1");
    exit;
}

$errors = [];
$success = "";

// Fetch doctors
$doctors = [];
$docRes = mysqli_query($conn, "SELECT id, name, speciality FROM doctors ORDER BY name");
while ($row = mysqli_fetch_assoc($docRes)) {
    $doctors[] = $row;
}

// Determine selected doctor
$selectedDoctorId = intval($_GET['doctor_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $appointment_date = $_POST['appointment_date'] ?? '';
    $time_slot = trim($_POST['time_slot'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    $today = date('Y-m-d');
    $maxDate = date('Y-m-d', strtotime('+3 months'));

    if ($doctor_id <= 0) $errors[] = "Please select a doctor.";
    if (!$appointment_date) $errors[] = "Please select a date.";
    if ($appointment_date < $today) $errors[] = "Appointment date cannot be in the past.";
    if ($appointment_date > $maxDate) $errors[] = "You can only book up to 3 months in advance.";
    if (!$time_slot) $errors[] = "Please select a time slot.";
    if (!$reason) $errors[] = "Please enter appointment reason.";

    if (!$errors) {
        $userCheck = mysqli_prepare($conn, "SELECT id FROM appointments WHERE user_id=? AND appointment_date=? AND time_slot=?");
        mysqli_stmt_bind_param($userCheck, "iss", $user['id'], $appointment_date, $time_slot);
        mysqli_stmt_execute($userCheck);
        mysqli_stmt_store_result($userCheck);
        if (mysqli_stmt_num_rows($userCheck) > 0) $errors[] = "You already have an appointment at this time.";
        mysqli_stmt_close($userCheck);
    }

    if (!$errors) {
        $doctorCheck = mysqli_prepare($conn, "SELECT id FROM appointments WHERE doctor_id=? AND appointment_date=? AND time_slot=?");
        mysqli_stmt_bind_param($doctorCheck, "iss", $doctor_id, $appointment_date, $time_slot);
        mysqli_stmt_execute($doctorCheck);
        mysqli_stmt_store_result($doctorCheck);
        if (mysqli_stmt_num_rows($doctorCheck) > 0) $errors[] = "This doctor is already booked at this time.";
        mysqli_stmt_close($doctorCheck);
    }

    if (!$errors) {
        $insert = mysqli_prepare($conn, "INSERT INTO appointments (user_id, doctor_id, appointment_date, time_slot, reason) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($insert, "iisss", $user['id'], $doctor_id, $appointment_date, $time_slot, $reason);
        if (mysqli_stmt_execute($insert)) {
            $aid = mysqli_insert_id($conn);
            mysqli_stmt_close($insert);
            header("Location: payment.php?aid=" . $aid);
            exit;
        } else {
            $errors[] = "Something went wrong. Try again.";
            mysqli_stmt_close($insert);
        }
    }
} else {
    $doctor_id = $selectedDoctorId;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment - Legendary Hospital</title>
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
      <li><a class="border-b-2 border-gray-900 font-bold">Appointments</a></li>
      <li><a href="client-dashboard.php">Profile</a></li>
      <li><a href="logout.php" class="text-red-600">Logout</a></li>
    </ul>
  </div>
</nav>

<!-- HEADER -->
<section class="bg-green-50 py-10 text-center">
  <h1 class="text-3xl font-bold mb-2">Book an Appointment</h1>
  <p class="text-gray-600">Choose your doctor & preferred time easily</p>
</section>

<!-- MAIN -->
<main class="flex-1 py-10 px-4">
<div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">

  <!-- APPOINTMENT FORM -->
  <div class="md:col-span-2 bg-white p-8 rounded-xl shadow-lg">
    <h2 class="text-xl font-semibold mb-4">Appointment Details</h2>

    <?php if ($errors): ?>
      <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-3 rounded">
        <ul class="list-disc pl-5">
          <?php foreach ($errors as $e): ?><li><?=htmlspecialchars($e)?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" class="grid md:grid-cols-2 gap-4">

      <div>
        <label class="text-sm font-medium">Full Name</label>
        <input value="<?=htmlspecialchars($user['fullname'])?>" disabled class="w-full bg-gray-100 border rounded px-3 py-2">
      </div>

      <div>
        <label class="text-sm font-medium">Email</label>
        <input value="<?=htmlspecialchars($user['email'])?>" disabled class="w-full bg-gray-100 border rounded px-3 py-2">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm font-medium">Doctor</label>
        <select name="doctor_id" required class="w-full border rounded px-3 py-2">
          <option value="">Select Doctor</option>
          <?php foreach ($doctors as $d): ?>
            <option value="<?= $d['id'] ?>" <?= ($doctor_id == $d['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($d['name']) ?> (<?= htmlspecialchars($d['speciality']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label class="text-sm font-medium">Date</label>
        <input type="date" name="appointment_date" required id="dateInput" class="w-full border rounded px-3 py-2">
      </div>

      <div>
        <label class="text-sm font-medium">Time Slot</label>
        <select name="time_slot" required class="w-full border rounded px-3 py-2">
          <option value="">Select Time</option>
          <option>09:00 AM - 10:00 AM</option>
          <option>10:00 AM - 11:00 AM</option>
          <option>01:00 PM - 02:00 PM</option>
          <option>03:00 PM - 04:00 PM</option>
        </select>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm font-medium">Reason</label>
        <textarea name="reason" rows="3" required class="w-full border rounded px-3 py-2"></textarea>
      </div>

      <div class="md:col-span-2">
        <button class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700">
          Proceed to Payment
        </button>
      </div>

    </form>
  </div>

  <!-- TIPS / INFO -->
  <div class="space-y-6">
    <div class="bg-white p-6 rounded-xl shadow">
      <h3 class="font-semibold mb-2">🩺 Appointment Tips</h3>
      <ul class="text-sm text-gray-600 space-y-1">
        <li>• Arrive 10 minutes early</li>
        <li>• Bring medical reports</li>
        <li>• Wear mask if needed</li>
        <li>• Emergency cases get priority</li>
      </ul>
    </div>

    <div class="bg-green-600 text-white p-6 rounded-xl shadow">
      <h3 class="font-semibold mb-2">Need Help?</h3>
      <p class="text-sm">Call our support team anytime</p>
      <p class="font-bold mt-2">📞 +977-555-12345</p>
    </div>
  </div>

</div>
</main>

<footer class="bg-gray-800 text-white text-center py-4 text-sm">
  © 2026 Legendary Hospital
</footer>

<script>
const d = document.getElementById('dateInput');
const today = new Date();
d.min = today.toISOString().split('T')[0];
const maxDate = new Date();
maxDate.setMonth(maxDate.getMonth() + 3);
d.max = maxDate.toISOString().split('T')[0];
</script>

</body>
</html>