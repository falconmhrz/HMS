<?php
session_start();
include 'config.php';

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user"]["id"];
$appointment_id = $_GET["id"] ?? null;

if (!$appointment_id) {
    header("Location: client_dashboard.php");
    exit;
}

// Only delete user's own appointment (security)
mysqli_query($conn, "DELETE FROM appointments WHERE id='$appointment_id' AND user_id='$user_id'");

header("Location: client_dashboard.php");
exit;
