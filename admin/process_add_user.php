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

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$role = $_POST['role'];

$sql = "INSERT INTO users
        (first_name, last_name, email, phone, password, role)
        VALUES
        (?, ?, ?, ?, ?, ?)";

$params = array(
    $first_name,
    $last_name,
    $email,
    $phone,
    $password,
    $role
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: users.php");
exit();

?>