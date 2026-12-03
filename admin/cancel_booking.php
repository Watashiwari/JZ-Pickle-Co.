<?php

session_start();

include "../php/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

if (!isset($_POST['booking_id'])) {
    header("Location: dashboard.php");
    exit();
}

$booking_id = $_POST['booking_id'];

$sql = "UPDATE bookings
        SET booking_status = 'Cancelled'
        WHERE booking_id = ?";

$params = array($booking_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: dashboard.php");
exit();

?>