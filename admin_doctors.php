<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$error = "";
$success = "";

/* DELETE DOCTOR */
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $conn->query("DELETE FROM doctors WHERE id=$id");
    $success = "Doctor deleted successfully.";
}

/* EDIT FETCH */
$editData = null;
if (isset($_GET["edit"])) {
    $id = intval($_GET["edit"]);
    $result = $conn->query("SELECT * FROM doctors WHERE id=$id");
    $editData = $result->fetch_assoc();
}

/* ADD OR UPDATE DOCTOR */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $speciality = $_POST["speciality"];
    $qualification = $_POST["qualification"];
    $phone = trim($_POST["phone"]);
    $imageName = $editData['image'] ?? 'default-doctor.png';

    /* IMAGE UPLOAD */
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "img/" . $imageName);
    }

    /* VALIDATION */
    if (!preg_match("/^[a-zA-Z\s.]+$/", $name)) {
        $error = "Doctor name cannot contain numbers.";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone must be 10 digits.";
    } else {

        if (!empty($_POST["doctor_id"])) {
            $id = intval($_POST["doctor_id"]);
            $stmt = $conn->prepare("UPDATE doctors SET name=?, speciality=?, qualification=?, phone=?, image=? WHERE id=?");
            $stmt->bind_param("sssssi", $name, $speciality, $qualification, $phone, $imageName, $id);
            $stmt->execute();
            $success = "Doctor updated successfully.";
        } else {
            $stmt = $conn->prepare("INSERT INTO doctors (name, speciality, qualification, phone, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssss", $name, $speciality, $qualification, $phone, $imageName);
            $stmt->execute();
            $success = "Doctor added successfully.";
        }
    }
}

/* FETCH ALL DOCTORS */
$doctors = $conn->query("SELECT * FROM doctors ORDER BY id DESC");

?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Doctors</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- Sidebar -->
<div class="w-64 bg-gray-900 text-gray-200 p-6">
    <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>

    <nav class="space-y-3 text-sm">
        <a href="admin_dashboard.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Dashboard</a>
        <a href="admin_doctors.php" class="block px-3 py-2 bg-gray-800 rounded">Doctors</a>
        <a href="admin_clients.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Patients</a>
        <a href="admin_appointments.php" class="block px-3 py-2 hover:bg-gray-800 rounded">Appointments</a>
        <a href="admin_logout.php" class="block px-3 py-2 text-red-400 hover:bg-gray-800 rounded">Logout</a>
    </nav>
</div>

<!-- Main Content -->
<div class="flex-1 p-10">

<h1 class="text-2xl font-semibold mb-8">Manage Doctors</h1>

<!-- FORM CARD -->
<div class="bg-white p-6 rounded shadow mb-8 max-w-3xl">

    <h3 class="font-semibold mb-4"><?php echo $editData ? "Edit Doctor" : "Add Doctor"; ?></h3>

    <?php if($error): ?>
        <div class="bg-red-100 text-red-600 p-3 rounded mb-4 text-sm"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="bg-green-100 text-green-600 p-3 rounded mb-4 text-sm"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">

        <input type="hidden" name="doctor_id" value="<?php echo $editData['id'] ?? ''; ?>">

        <div>
            <label class="block text-sm mb-1">Doctor Name</label>
            <input type="text" name="name" required value="<?php echo $editData['name'] ?? ''; ?>" class="w-full border rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm mb-1">Specialization</label>
            <select name="speciality" required class="w-full border rounded px-3 py-2 text-sm">
                <?php
                $specializations = ["Cardiologist","Dermatologist","Pediatrician","Orthopedic","Neurologist","Gynecologist","ENT Specialist","Dentist","Psychiatrist","General Physician"];
                foreach ($specializations as $spec) {
                    $selected = ($editData && $editData['speciality']==$spec) ? "selected" : "";
                    echo "<option $selected>$spec</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label class="block text-sm mb-1">Qualification</label>
            <select name="qualification" required class="w-full border rounded px-3 py-2 text-sm">
                <?php
                $qualifications = ["MBBS","MBBS, MD","MBBS, MS","BDS","BDS, MDS","MD","MS","DM","MCh","PhD"];
                foreach ($qualifications as $q) {
                    $selected = ($editData && $editData['qualification']==$q) ? "selected" : "";
                    echo "<option $selected>$q</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label class="block text-sm mb-1">Phone</label>
            <input type="text" name="phone" maxlength="10" required value="<?php echo $editData['phone'] ?? ''; ?>" class="w-full border rounded px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm mb-1">Doctor Image</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm">
            <?php if($editData && $editData['image']): ?>
                <img src="img/<?= $editData['image'] ?>" class="w-20 h-20 mt-2 rounded-full object-cover">
            <?php else: ?>
                <img src="img/default-doctor.png" class="w-20 h-20 mt-2 rounded-full object-cover">
            <?php endif; ?>
        </div>

        <button type="submit" class="bg-gray-900 text-white px-5 py-2 rounded text-sm hover:bg-gray-800"><?php echo $editData ? "Update Doctor" : "Add Doctor"; ?></button>

    </form>
</div>

<!-- DOCTOR LIST CARD -->
<div class="bg-white p-6 rounded shadow">

    <h3 class="font-semibold mb-4">Doctor List</h3>

    <table class="w-full text-sm">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">Image</th>
                <th class="text-left py-2">Name</th>
                <th class="text-left py-2">Speciality</th>
                <th class="text-left py-2">Qualification</th>
                <th class="text-left py-2">Phone</th>
                <th class="text-left py-2">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $doctors->fetch_assoc()): ?>
            <tr class="border-b">
                <td class="py-2">
                    <img src="img/<?= $row['image'] ?? 'default-doctor.png' ?>" class="w-12 h-12 rounded-full object-cover">
                </td>
                <td class="py-2"><?= $row["name"] ?></td>
                <td class="py-2"><?= $row["speciality"] ?></td>
                <td class="py-2"><?= $row["qualification"] ?></td>
                <td class="py-2"><?= $row["phone"] ?></td>
                <td class="py-2 space-x-2">
                    <a href="?edit=<?= $row["id"] ?>" class="px-3 py-1 bg-gray-800 text-white rounded text-xs">Edit</a>
                    <a href="?delete=<?= $row["id"] ?>" onclick="return confirm('Delete this doctor?')" class="px-3 py-1 bg-red-500 text-white rounded text-xs">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

</div>
</div>
</body>
</html>