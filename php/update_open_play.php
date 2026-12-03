<?php

session_start();

include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: ../index.php");
    exit();
}

// GET FORM DATA
$session_id = $_POST['session_id'];
$title = $_POST['title'];
$court_name = $_POST['court_name'];
$play_date = $_POST['play_date'];
$play_day = date('l', strtotime($play_date));
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$skill_level = $_POST['skill_level'];
$max_players = $_POST['max_players'];
$status = $_POST['status'];

// UPDATE DATA
$sql = "UPDATE open_play_sessions
        SET title = ?, court_name = ?, play_date = ?, play_day = ?,
            start_time = ?, end_time = ?, skill_level = ?,
            max_players = ?, status = ?
        WHERE session_id = ?";

$params = array(
    $title,
    $court_name,
    $play_date,
    $play_day,
    $start_time,
    $end_time,
    $skill_level,
    $max_players,
    $status,
    $session_id
);

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt == false)
    die(print_r(sqlsrv_errors(), true));

header("Location: ../admin/open_play.php");
exit();

?>