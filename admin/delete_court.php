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

if (!isset($_POST['court_id'])) {
    header("Location: courts.php");
    exit();
}

$court_id = $_POST['court_id'];

$sql = "DELETE FROM courts
        WHERE court_id = ?";

$params = array($court_id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: courts.php");
exit();

?>