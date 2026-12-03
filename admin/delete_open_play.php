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

if (!isset($_POST['open_play_id'])) {
    header("Location: open_play.php");
    exit();
}

$id = $_POST['open_play_id'];

$sql = "DELETE FROM open_play_sessions
        WHERE session_id = ?";

$params = array($id);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: open_play.php");
exit();

?>