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

$court_id = $_POST['court_id'];
$court_name = $_POST['court_name'];
$location = $_POST['location'];
$hourly_rate = $_POST['hourly_rate'];
$status = $_POST['status'];

// CHECK IF A NEW IMAGE WAS UPLOADED
if ($_FILES['image']['name'] != "") {
    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name, "../images/".$image);

    $sql = "UPDATE courts
            SET court_name = ?, location = ?, hourly_rate = ?,
                image = ?, status = ?
            WHERE court_id = ?";

    $params = array(
        $court_name,
        $location,
        $hourly_rate,
        $image,
        $status,
        $court_id
    );
} else {
    $sql = "UPDATE courts
            SET court_name = ?, location = ?, hourly_rate = ?,
                status = ?
            WHERE court_id = ?";

    $params = array(
        $court_name,
        $location,
        $hourly_rate,
        $status,
        $court_id
    );
}

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: courts.php");
exit();

?>