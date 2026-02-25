<?php
include 'config.php';

$pid = intval($_GET['pid']);

mysqli_query($conn,
    "UPDATE payments SET status='paid' WHERE id=$pid"
);

header("Location: client_appointments.php");
exit;
