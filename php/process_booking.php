<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$court_id = isset($_POST['court_id']) ? (int)$_POST['court_id'] : 0;
$booking_date = trim((string)($_POST['date'] ?? ''));
$time = trim((string)($_POST['time'] ?? ''));

if ($court_id <= 0 || empty($booking_date) || empty($time)) {
    header("Location: ../booking.php?court_id={$court_id}&error=booked");
    exit();
}

// FIND COURT DETAILS
$sql = "SELECT court_name, location, hourly_rate
        FROM courts
        WHERE court_id = ?";

$params = array($court_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

$court = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$court)
    die("Court not found.");

$court_name = (string)$court['court_name'];
$location = (string)$court['location'];
$price = (float)$court['hourly_rate'];

// TIME CONVERSION
$start_time = "";
$end_time = "";

if ($time == "8:00 AM - 9:00 AM") {
    $start_time = "08:00:00";
    $end_time = "09:00:00";
} else if ($time == "10:00 AM - 11:00 AM") {
    $start_time = "10:00:00";
    $end_time = "11:00:00";
} else if ($time == "2:00 PM - 3:00 PM") {
    $start_time = "14:00:00";
    $end_time = "15:00:00";
} else if ($time == "5:00 PM - 6:00 PM") {
    $start_time = "17:00:00";
    $end_time = "18:00:00";
} else {
    header("Location: ../booking.php?court_id={$court_id}&error=booked");
    exit();
}

$duration = 1;
$total_price = $price * $duration;
$booking_status = "Pending";

// CHECK EXISTING BOOKING & INSERT BOOKING
$sql = "SELECT *
        FROM bookings
        WHERE court_id = ?
        AND booking_date = ?
        AND start_time = ?
        AND booking_status <> 'Cancelled'";

$params = array($court_id, $booking_date, $start_time);

$check = sqlsrv_query($conn, $sql, $params);
if ($check == false)
    die(print_r(sqlsrv_errors(), true));

if (sqlsrv_has_rows($check)) {
    header("Location: ../booking.php?court_id={$court_id}&error=booked");
    exit();
}

$sql = "INSERT INTO bookings
        (user_id, court_id, booking_date, start_time, end_time,
         duration, total_price, booking_status, created_at)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, GETDATE())";

$params = array(
    $user_id,
    $court_id,
    $booking_date,
    $start_time,
    $end_time,
    $duration,
    $total_price,
    $booking_status
);

$result = sqlsrv_query($conn, $sql, $params);
if ($result == false) {
    echo "Booking Failed!";
    exit();
}

$q_court = urlencode($court_name);
$q_loc = urlencode($location);
$q_date = urlencode(date("F d, Y", strtotime($booking_date)));
$q_time = urlencode($time);

header("Location: ../courts.php?booking=success&court={$q_court}&location={$q_loc}&date={$q_date}&time={$q_time}");
exit();

?>