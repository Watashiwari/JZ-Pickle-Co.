<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_POST['booking_id'])) {
    header("Location: ../profile.php");
    exit();
}

$booking_id = $_POST['booking_id'];
$user_id = $_SESSION['user_id'];

// UPDATE STATUS
$sql = "UPDATE bookings
        SET booking_status = 'Cancelled'
        WHERE booking_id = ?
        AND user_id = ?";

$params = array($booking_id, $user_id);

$result = sqlsrv_query($conn, $sql, $params);
if ($result == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: ../profile.php");
exit();

?>