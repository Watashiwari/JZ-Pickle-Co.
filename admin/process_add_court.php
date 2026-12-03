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

$court_name = $_POST['court_name'];
$location = $_POST['location'];
$hourly_rate = $_POST['hourly_rate'];
$status = $_POST['status'];

// IMAGE
$image = $_FILES['image']['name'];
$temp_name = $_FILES['image']['tmp_name'];

$target = "../images/".$image;

move_uploaded_file($temp_name, $target);

// INSERT
$sql = "INSERT INTO courts
        (court_name, location, hourly_rate, image, status)
        VALUES
        (?, ?, ?, ?, ?)";

$params = array(
    $court_name,
    $location,
    $hourly_rate,
    $image,
    $status
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: courts.php");
exit();

?>