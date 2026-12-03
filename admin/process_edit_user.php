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

$user_id = $_POST['user_id'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$username = $_POST['username'];
$email = $_POST['email'];
$contact_number = $_POST['contact_number'];
$city = $_POST['city'];
$province = $_POST['province'];
$role = $_POST['role'];

$sql = "UPDATE users
        SET first_name = ?, last_name = ?, username = ?,
            email = ?, contact_number = ?, city = ?,
            province = ?, role = ?
        WHERE user_id = ?";

$params = array(
    $first_name,
    $last_name,
    $username,
    $email,
    $contact_number,
    $city,
    $province,
    $role,
    $user_id
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: users.php");
exit();

?>